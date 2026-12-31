<?php

namespace App\Support;

use App\Models\CourseOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS to customers through bulksmsbd.net (Admin → SMS Setting).
 * After an order: the course message when it has a course or class, the book message when it has a book.
 * Sending never stops an order: every failure is only written to the SMS log.
 */
class Sms
{
    public const SEND_URL = 'https://bulksmsbd.net/api/smsapi';
    public const BALANCE_URL = 'https://bulksmsbd.net/api/getBalanceApi';

    public const DEFAULTS = [
        'enabled'        => false,
        'api_key'        => '',
        'sender_id'      => '8809617611021',
        'course_on'      => true,
        'book_on'        => true,
        'course_message' => 'Welcome to Gazi Online School! Thank you for enrolling in our course. Wishing you a successful learning journey. Happy Learning!',
        'book_message'   => 'Thank you for purchasing a book from Gazi Online School! We appreciate your trust. Happy reading and best wishes for your learning journey!',
    ];

    /** Codes bulksmsbd.net answers with (202 = sent). */
    public const CODES = [
        202  => 'SMS submitted successfully',
        1001 => 'Invalid number',
        1002 => 'Sender ID not correct or disabled',
        1003 => 'Required fields missing',
        1005 => 'Internal error',
        1006 => 'Balance validity not available',
        1007 => 'Balance insufficient',
        1011 => 'User ID not found',
        1012 => 'Masking SMS must be sent in Bengali',
        1013 => 'Sender ID has no gateway for this API key',
        1014 => 'Sender type name not found for this key',
        1015 => 'Sender ID has no valid gateway for this API key',
        1016 => 'Sender type name active price info not found',
        1017 => 'Sender type name price info not found',
        1018 => 'Account disabled',
        1019 => 'Sender type price disabled',
        1020 => 'Parent account not found',
        1021 => 'Parent active sender type price not found',
        1031 => 'Account not verified, contact the provider',
        1032 => 'IP not whitelisted',
    ];

    public static function settings(): array
    {
        $raw = general()->sms_gateway ?? null;
        $saved = is_array($raw) ? $raw : (json_decode($raw ?: '[]', true) ?: []);
        return array_merge(self::DEFAULTS, array_intersect_key($saved, self::DEFAULTS));
    }

    public static function ready(): bool
    {
        $s = self::settings();
        return $s['enabled'] && trim($s['api_key']) !== '' && trim($s['sender_id']) !== '';
    }

    /** 01XXXXXXXXX / +8801XXXXXXXXX / 8801XXXXXXXXX → 8801XXXXXXXXX (null when not a BD mobile). */
    public static function number(?string $mobile): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $mobile);
        if (preg_match('/^(?:88)?(01[3-9]\d{8})$/', $digits, $m)) {
            return '88' . $m[1];
        }
        return null;
    }

    /** Messages for an order, by kind: ['course' => text, 'book' => text]. */
    public static function messagesFor(CourseOrder $order): array
    {
        $s = self::settings();
        $order->loadMissing('items');
        $hasCourse = $order->items->contains(fn ($i) => $i->course_id || $i->lesson_id);
        $hasBook = $order->items->contains(fn ($i) => $i->book_id);
        $out = [];
        if ($hasCourse && $s['course_on'] && trim($s['course_message']) !== '') {
            $out['course'] = self::fill($s['course_message'], $order);
        }
        if ($hasBook && $s['book_on'] && trim($s['book_message']) !== '') {
            $out['book'] = self::fill($s['book_message'], $order);
        }
        return $out;
    }

    /** {name} and {invoice} in a message become the customer's name and the order number. */
    public static function fill(string $text, CourseOrder $order): string
    {
        return strtr(trim($text), ['{name}' => trim((string) $order->name), '{invoice}' => (string) $order->invoice]);
    }

    /** Send the order SMS (called after the order page has answered). */
    public static function orderPlaced(int $orderId): void
    {
        try {
            if (!self::ready()) {
                return;
            }
            $order = CourseOrder::with('items')->find($orderId);
            if (!$order) {
                return;
            }
            foreach (self::messagesFor($order) as $kind => $text) {
                self::send($order->mobile, $text, $kind, $order->id);
            }
        } catch (\Throwable $e) {
            Log::warning('Order SMS failed: ' . $e->getMessage(), ['order' => $orderId]);
        }
    }

    /** Send one SMS; returns [ok, readable answer]. Always written to the SMS log. */
    public static function send(?string $mobile, string $message, string $kind = 'other', ?int $orderId = null): array
    {
        $s = self::settings();
        $number = self::number($mobile);
        if (!$number) {
            return self::log($orderId, $kind, (string) $mobile, $message, false, 'Not a valid Bangladeshi mobile number');
        }
        if (trim($s['api_key']) === '' || trim($s['sender_id']) === '') {
            return self::log($orderId, $kind, $number, $message, false, 'API key or Sender ID is missing');
        }

        try {
            $res = Http::asForm()->timeout(20)->connectTimeout(10)->post(self::SEND_URL, [
                'api_key'  => trim($s['api_key']),
                'type'     => 'text',
                'number'   => $number,
                'senderid' => trim($s['sender_id']),
                'message'  => $message,
            ]);
            $json = $res->json();
            $code = (int) ($json['response_code'] ?? 0);
            $ok = $res->successful() && $code === 202;
            $answer = $code
                ? $code . ': ' . (trim((string) ($json['error_message'] ?? '')) ?: trim((string) ($json['success_message'] ?? '')) ?: (self::CODES[$code] ?? 'Unknown answer'))
                : 'HTTP ' . $res->status() . ': ' . mb_substr(trim(strip_tags($res->body())), 0, 200);
            return self::log($orderId, $kind, $number, $message, $ok, $answer);
        } catch (\Throwable $e) {
            return self::log($orderId, $kind, $number, $message, false, 'Connection failed: ' . mb_substr($e->getMessage(), 0, 200));
        }
    }

    /** SMS balance; null when it cannot be read. */
    public static function balance(): ?string
    {
        $key = trim(self::settings()['api_key']);
        if ($key === '') {
            return null;
        }
        try {
            $res = Http::timeout(10)->connectTimeout(6)->get(self::BALANCE_URL, ['api_key' => $key]);
            $json = $res->json();
            if (is_array($json) && isset($json['balance'])) {
                $left = $json['remaining_non_masking_sms'] ?? null;
                return '৳' . $json['balance'] . ($left !== null ? ' (about ' . $left . ' SMS left)' : '');
            }
            if (is_array($json) && isset($json['response_code']) && (int) $json['response_code'] !== 202) {
                return null;
            }
            $body = trim(strip_tags($res->body()));
            return $res->successful() && $body !== '' && mb_strlen($body) < 40 ? $body : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected static function log(?int $orderId, string $kind, string $number, string $message, bool $ok, string $answer): array
    {
        try {
            DB::table('sms_logs')->insert([
                'order_id'   => $orderId,
                'kind'       => mb_substr($kind, 0, 20),
                'number'     => mb_substr($number, 0, 20),
                'message'    => $message,
                'status'     => $ok ? 'sent' : 'failed',
                'response'   => mb_substr($answer, 0, 500),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('SMS log failed: ' . $e->getMessage());
        }
        return [$ok, $answer];
    }
}
