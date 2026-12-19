<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liên hệ từ khách hàng</title>
</head>

<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:560px; background-color:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#4f46e5; padding:20px 24px;">
                            <span style="color:#ffffff; font-size:18px; font-weight:700;">{{ config('app.name') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <h1 style="margin:0 0 12px; font-size:18px; color:#1e293b;">Nội dung liên hệ mới</h1>
                            <p style="margin:0 0 16px; font-size:14px; color:#475569; line-height:1.6;">
                                Bạn nhận được một yêu cầu hỗ trợ từ khách hàng với thông tin như sau:
                            </p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border-collapse:collapse; font-size:14px; color:#334155;">
                                <tr>
                                    <td style="padding:8px 0; width:140px; color:#64748b;">Họ tên</td>
                                    <td style="padding:8px 0; font-weight:600;">{{ $data['name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#64748b;">Email</td>
                                    <td style="padding:8px 0; font-weight:600;">{{ $data['email'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#64748b;">Số điện thoại</td>
                                    <td style="padding:8px 0; font-weight:600;">{{ $data['phone'] ?: 'Không cung cấp' }}</td>
                                </tr>
                            </table>
                            <div style="margin-top:16px; padding:16px; background-color:#f8fafc; border-left:3px solid #4f46e5; border-radius:6px;">
                                <p style="margin:0 0 6px; font-size:13px; color:#64748b; font-weight:600;">Nội dung cần hỗ trợ:</p>
                                <p style="margin:0; font-size:14px; color:#1e293b; line-height:1.6;">
                                    {!! nl2br(e($data['message'])) !!}
                                </p>
                            </div>
                            <p style="margin:16px 0 0; font-size:13px; color:#64748b; line-height:1.6;">
                                Bạn có thể trả lời trực tiếp email này để phản hồi tới khách hàng.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 24px; background-color:#f8fafc; text-align:center;">
                            <p style="margin:0; font-size:12px; color:#94a3b8;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. Email tự động từ form liên hệ.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
