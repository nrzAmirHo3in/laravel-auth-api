<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>کد تأیید ایمیل</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7fa; font-family:'Segoe UI',Tahoma,Arial,sans-serif; direction:rtl;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f7fa; padding:40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0"
                       style="background-color:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.08); max-width:600px;">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); padding:40px 32px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:24px; font-weight:700;">
                                {{ config('app.name') }}
                            </h1>
                            <p style="margin:8px 0 0; color:rgba(255,255,255,0.85); font-size:14px;">
                                تأیید آدرس ایمیل
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px 32px;">
                            <h2 style="margin:0 0 16px; color:#1a202c; font-size:20px; font-weight:600;">
                                سلام {{ $user->name }} عزیز 👋
                            </h2>

                            <p style="margin:0 0 24px; color:#4a5568; font-size:15px; line-height:1.8;">
                                از ثبت‌نام شما متشکریم! برای تکمیل فرآیند و تأیید آدرس ایمیل خود، کد زیر را وارد کنید:
                            </p>

                            {{-- Code Box --}}
                            <div style="background-color:#f0f4ff; border:2px dashed #667eea; border-radius:12px; padding:24px; text-align:center; margin-bottom:24px;">
                                <span style="font-size:32px; font-weight:700; letter-spacing:8px; color:#667eea; direction:ltr; display:inline-block;">
                                    {{ $code }}
                                </span>
                            </div>

                            <p style="margin:0 0 8px; color:#718096; font-size:13px; line-height:1.8;">
                                ⏰ این کد تا <strong>۶۰ دقیقه</strong> آینده معتبر است.
                            </p>

                            <p style="margin:0; color:#718096; font-size:13px; line-height:1.8;">
                                🔒 اگر این درخواست را شما ثبت نکرده‌اید، این ایمیل را نادیده بگیرید.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color:#f9fafb; padding:24px 32px; text-align:center; border-top:1px solid #e5e7eb;">
                            <p style="margin:0; color:#9ca3af; font-size:12px;">
                                © {{ date('Y') }} {{ config('app.name') }}. تمامی حقوق محفوظ است.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
