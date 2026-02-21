<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Password Akun Dimsum</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f6f6; padding: 30px;">

    <div style="max-width: 600px; margin: auto; background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #1e3a8a; color: white; padding: 20px; text-align: center;">
            <h1>🍜 Dimsum Account</h1>
        </div>

        <div style="padding: 20px; color: #333;">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>

            <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun Dimsum Anda.</p>

            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ $url }}" style="background: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                    Reset Password
                </a>
            </p>

            <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>

            <p>Salam hangat,<br><strong>Tim Dimsum 🍥</strong></p>
        </div>

        <div style="background: #f3f4f6; color: #666; text-align: center; padding: 10px;">
            © {{ date('Y') }} Dimsum. All rights reserved.
        </div>
    </div>

</body>
</html>
