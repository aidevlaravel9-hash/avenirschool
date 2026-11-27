<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>New Contact Inquiry</title></head>
<body style="margin:0;padding:24px;background:#f4f1f5;font-family:Arial,Helvetica,sans-serif;color:#2b2230;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #e6dfe9;">
    <tr>
        <td style="background:#5b1f4f;padding:20px 24px;color:#ffffff;">
            <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#e2c27a;">Avenir International School</div>
            <div style="font-size:20px;font-weight:bold;margin-top:4px;">New Contact Us Inquiry</div>
        </td>
    </tr>
    <tr>
        <td style="padding:24px;">
            <p style="margin:0 0 16px;font-size:14px;">A new inquiry was submitted from the website Contact Us page.</p>
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                @foreach ([
                    'Name' => $inquiry->name,
                    'Email' => $inquiry->email,
                    'Phone' => $inquiry->phone,
                    'Type of Inquiry' => $inquiry->inquiry_type,
                ] as $label => $value)
                <tr>
                    <th align="left" style="width:34%;padding:10px 12px;background:#f8f4f9;border:1px solid #e6dfe9;font-weight:bold;">{{ $label }}</th>
                    <td style="padding:10px 12px;border:1px solid #e6dfe9;">{{ $value }}</td>
                </tr>
                @endforeach
                <tr>
                    <th align="left" valign="top" style="padding:10px 12px;background:#f8f4f9;border:1px solid #e6dfe9;font-weight:bold;">Message</th>
                    <td style="padding:10px 12px;border:1px solid #e6dfe9;">{!! nl2br(e($inquiry->message)) !!}</td>
                </tr>
                <tr>
                    <th align="left" style="padding:10px 12px;background:#f8f4f9;border:1px solid #e6dfe9;font-weight:bold;">Received</th>
                    <td style="padding:10px 12px;border:1px solid #e6dfe9;">{{ $inquiry->created_at?->timezone(config('app.timezone'))->format('d M Y, h:i A') }}</td>
                </tr>
            </table>
            <p style="margin:18px 0 0;font-size:12px;color:#7a6c80;">Reply to this e-mail to answer {{ $inquiry->name }} directly.</p>
        </td>
    </tr>
</table>
</body>
</html>
