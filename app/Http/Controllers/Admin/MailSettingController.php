<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Admin > Mail settings: SMTP configuration + "send test mail". */
class MailSettingController extends Controller
{
    public function edit()
    {
        $setting = MailSetting::first();

        return view('admin.mail-settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'host'         => 'required|string|max:190',
            'port'         => 'required|integer|min:1|max:65535',
            'username'     => 'nullable|string|max:190',
            'password'     => 'nullable|string|max:500',
            'encryption'   => 'nullable|in:tls,ssl',
            'from_address' => 'required|email|max:190',
            'from_name'    => 'nullable|string|max:190',
        ]);
        $data['mailer'] = 'smtp';

        $setting = MailSetting::first() ?? new MailSetting();

        // empty password field = keep the saved password
        if (($data['password'] ?? '') === '') {
            unset($data['password']);
        }

        $setting->fill($data)->save();

        return redirect()->route('admin.mail-settings.edit')->with('success', 'Mail settings saved.');
    }

    public function test(Request $request)
    {
        $data = $request->validate(['test_email' => 'required|email']);

        MailSetting::applyToConfig();

        try {
            Mail::purge();   // use the newest settings
            Mail::html(
                '<p>Hello,</p><p>This is a <strong>test e-mail</strong> from the ' . e(config('app.name')) . ' admin panel.</p>'
                . '<p>If you received it, your mail settings are working.</p><p>Sent: ' . now()->format('d M Y, h:i A') . '</p>',
                fn ($m) => $m->to($data['test_email'])->subject('Test mail - ' . config('app.name'))
            );
        } catch (Throwable $e) {
            return back()->withInput()->withErrors(['test_email' => 'Test mail failed: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Test mail sent to ' . $data['test_email'] . '.');
    }
}
