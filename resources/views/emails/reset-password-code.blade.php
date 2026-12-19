<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mã đặt lại mật khẩu</title>
</head>

<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:480px; background-color:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#4f46e5; padding:20px 24px;">
                            <span style="color:#ffffff; font-size:18px; font-weight:700;">{{ config('app.name') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <h1 style="margin:0 0 12px; font-size:18px; color:#1e293b;">Đặt lại mật khẩu</h1>
                            <p style="margin:0 0 16px; font-size:14px; color:#475569; line-height:1.6;">
                                Bạn vừa yêu cầu đặt lại mật khẩu. Vui lòng sử dụng mã xác nhận dưới đây để hoàn tất:
                            </p>
                            <div style="text-align:center; margin:24px 0;">
                                <span
                                    style="display:inline-block; padding:14px 28px; font-size:28px; font-weight:700; letter-spacing:8px; color:#4f46e5; background-color:#eef2ff; border-radius:10px;">
                                    {{ $code }}
                                </span>
                            </div>
                            <p style="margin:0 0 8px; font-size:13px; color:#64748b; line-height:1.6;">
                                Mã có hiệu lực trong <strong>10 phút</strong>. Nếu bạn không thực hiện yêu cầu này, hãy bỏ qua email này.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px; background-color:#f8fafc; text-align:center;">
                            <p style="margin:0; font-size:12px; color:#94a3b8;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. Email tự động, vui lòng không trả lời.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
