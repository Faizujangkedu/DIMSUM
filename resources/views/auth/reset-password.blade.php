<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Dimsum</title>
</head>
<body style="background-color:#0b1120; color:#ffffff; font-family:'Segoe UI',Roboto,Arial,sans-serif; margin:0; padding:0;">
    <table role="presentation" style="width:100%; border-collapse:collapse; padding:0; margin:0;">
        <tr>
            <td align="center" style="padding:40px 0;">
                <table role="presentation" style="max-width:600px; width:100%; background-color:#111827; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td style="background-color:#1e3a8a; text-align:center; padding:30px;">
                            <div style="font-size:48px;">🍜</div>
                            <h1 style="margin:10px 0 0; color:#fff;">Dimsum</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:40px 30px; text-align:left;">
                            <h2 style="color:#fff;">Atur Ulang Kata Sandi Anda</h2>
                            <p style="color:#d1d5db; line-height:1.6;">
                                Hai {{ $user->name ?? 'Pengguna' }},<br><br>
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun Dimsum Anda.<br>
                                Klik tombol di bawah ini untuk membuat kata sandi baru.
                            </p>

                            <p style="text-align:center; margin:40px 0;">
                                <a href="{{ $url }}" 
                                   style="background-color:#2563eb; color:#fff; text-decoration:none; padding:14px 32px; border-radius:30px; font-weight:bold; display:inline-block;">
                                    🔒 Atur Ulang Kata Sandi
                                </a>
                            </p>

                            <p style="color:#9ca3af; font-size:14px; line-height:1.6;">
                                Tautan ini berlaku selama 60 menit.<br>
                                Jika Anda tidak meminta pengaturan ulang ini, abaikan saja email ini.
                            </p>

                            <p style="color:#9ca3af; font-size:14px; margin-top:30px;">
                                Salam hangat,<br>
                                <strong>Tim Dimsum Support 🍱</strong>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#1f2937; text-align:center; padding:20px; font-size:12px; color:#9ca3af;">
                            &copy; {{ date('Y') }} Dimsum. Semua hak dilindungi.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
