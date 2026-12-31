<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Sms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Admin → SMS Setting: bulksmsbd.net key, the two order messages, a test SMS and the SMS log. */
class SmsSettingController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.setting.sms-gateway', [
            'sms'     => Sms::settings(),
            'balance' => $r->boolean('balance') ? Sms::balance() : null,
            'askedBalance' => $r->boolean('balance'),
            'logs'    => DB::table('sms_logs')->latest('id')->paginate(30)->withQueryString(),
            'counts'  => DB::table('sms_logs')->selectRaw('status, COUNT(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function save(Request $r)
    {
        $data = $r->validate([
            'api_key'        => 'nullable|string|max:200',
            'sender_id'      => 'required|string|max:30',
            'course_message' => 'nullable|string|max:1000',
            'book_message'   => 'nullable|string|max:1000',
        ], ['sender_id.required' => 'Sender ID is required.']);

        $old = Sms::settings();
        $settings = [
            'enabled'        => $r->boolean('enabled'),
            // An empty key box keeps the saved key (it is not shown in full)
            'api_key'        => trim((string) ($data['api_key'] ?? '')) ?: $old['api_key'],
            'sender_id'      => trim($data['sender_id']),
            'course_on'      => $r->boolean('course_on'),
            'book_on'        => $r->boolean('book_on'),
            'course_message' => trim((string) ($data['course_message'] ?? '')),
            'book_message'   => trim((string) ($data['book_message'] ?? '')),
        ];
        if ($r->boolean('remove_key')) {
            $settings['api_key'] = '';
            $settings['enabled'] = false;
        }
        if ($settings['enabled'] && $settings['api_key'] === '') {
            return back()->withInput()->with('error', 'Add the API key before turning SMS on.');
        }

        $g = general();
        $g->sms_gateway = json_encode($settings, JSON_UNESCAPED_UNICODE);
        $g->save();

        return redirect()->route('admin.sms-settings')->with('success', 'SMS settings saved');
    }

    public function test(Request $r)
    {
        $data = $r->validate([
            'test_number'  => ['required', 'regex:/^(\+?88)?01[3-9][0-9]{8}$/'],
            'test_message' => 'required|string|max:1000',
        ], ['test_number.regex' => 'Enter a valid Bangladeshi mobile number (01XXXXXXXXX).']);

        [$ok, $answer] = Sms::send($data['test_number'], $data['test_message'], 'test');

        return redirect()->route('admin.sms-settings')
            ->with($ok ? 'success' : 'error', ($ok ? 'Test SMS sent. ' : 'Test SMS not sent. ') . $answer);
    }
}
