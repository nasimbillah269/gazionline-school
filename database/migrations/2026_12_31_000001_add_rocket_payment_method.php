<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds Rocket (Send Money, same number as bKash) to the saved payment methods,
 * right after Nagad. Admin → Payment Methods can change or turn it off.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('generals')->get(['id', 'payment_methods']) as $row) {
            $list = json_decode($row->payment_methods ?: '[]', true) ?: [];
            if (!$list || collect($list)->contains('key', 'rocket')) {
                continue;
            }
            $number = collect($list)->firstWhere('key', 'bkash')['account'] ?? '01611261604';
            $rocket = [
                'key'     => 'rocket',
                'name'    => 'Rocket',
                'enabled' => true,
                'type'    => 'Send Money (Personal)',
                'account' => $number,
                'details' => '',
                'steps'   => "Open your Rocket app (or dial *322#) and choose \"Send Money\".\nEnter the number shown above and the total amount.\nComplete the payment, then copy the Transaction ID (TxnID).",
            ];
            $at = collect($list)->search(fn ($m) => ($m['key'] ?? '') === 'nagad');
            array_splice($list, $at === false ? count($list) : $at + 1, 0, [$rocket]);
            DB::table('generals')->where('id', $row->id)->update(['payment_methods' => json_encode($list, JSON_UNESCAPED_UNICODE)]);
        }
    }

    public function down(): void
    {
        foreach (DB::table('generals')->get(['id', 'payment_methods']) as $row) {
            $list = json_decode($row->payment_methods ?: '[]', true) ?: [];
            $kept = array_values(array_filter($list, fn ($m) => ($m['key'] ?? '') !== 'rocket'));
            if (count($kept) !== count($list)) {
                DB::table('generals')->where('id', $row->id)->update(['payment_methods' => json_encode($kept, JSON_UNESCAPED_UNICODE)]);
            }
        }
    }
};
