<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Code — MyStore</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f0;font-family:'DM Sans',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f0;padding:40px 0;">
        <tr>
            <td align="center">
                <table width="520" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td style="background:#0a0a0a;padding:32px 40px;text-align:center;">
                            <p style="margin:0;font-family:Georgia,serif;font-size:24px;font-weight:300;letter-spacing:0.2em;color:#f9f9f7;text-transform:uppercase;">MyStore</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:40px 40px 32px;">
                            <p style="margin:0 0 8px;font-size:22px;font-weight:400;color:#0a0a0a;">Hello, {{ $name }}!</p>
                            <p style="margin:0 0 28px;font-size:14px;color:#888;line-height:1.6;">
                                Aapka MyStore account verify karne ke liye yeh OTP code use karein. Yeh code <strong>10 minutes</strong> tak valid hai.
                            </p>

                            {{-- OTP Box --}}
                            <div style="background:#f8f7f4;border:1.5px dashed #d0d0d0;border-radius:10px;padding:28px;text-align:center;margin-bottom:28px;">
                                <p style="margin:0 0 6px;font-size:11px;letter-spacing:0.15em;text-transform:uppercase;color:#aaa;">Verification Code</p>
                                <p style="margin:0;font-size:42px;font-weight:600;letter-spacing:0.25em;color:#0a0a0a;font-family:monospace;">{{ $otp }}</p>
                            </div>

                            <p style="margin:0;font-size:13px;color:#aaa;line-height:1.6;">
                                Agar aap ne yeh account create nahi kiya toh is email ko ignore karein.<br>
                                Kisi ke saath yeh code share na karein.
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f8f7f4;padding:20px 40px;border-top:1px solid #eee;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#bbb;">© {{ date('Y') }} MyStore. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>