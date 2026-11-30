<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $replySubject }}</title>
</head>
<body style="margin:0;padding:0;background:#F5F7FA;font-family:Arial,Helvetica,sans-serif;color:#334155;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F7FA;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#153E75;padding:22px 32px;color:#ffffff;font-size:20px;font-weight:bold;">
                            {{ config('zeyla.name') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;font-size:16px;line-height:1.6;">
                            <p style="margin:0 0 16px;">Hello {{ $contact->name }},</p>

                            <div style="margin:0 0 24px;">{!! nl2br(e($replyBody)) !!}</div>

                            <p style="margin:0;">Best regards,<br><strong style="color:#153E75;">{{ config('zeyla.name') }}</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 32px;">
                            <div style="border-left:3px solid #CBD5E1;padding:4px 0 4px 16px;font-size:14px;line-height:1.55;color:#64748B;">
                                <p style="margin:0 0 6px;font-weight:bold;">Your message to us</p>
                                {!! nl2br(e($contact->message)) !!}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#F8FAFC;padding:18px 32px;font-size:13px;color:#64748B;">
                            {{ config('zeyla.address') }}<br>
                            <a href="mailto:{{ config('zeyla.email') }}" style="color:#2563EB;text-decoration:none;">{{ config('zeyla.email') }}</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
