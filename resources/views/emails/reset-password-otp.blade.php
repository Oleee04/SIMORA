<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Reset Password SIMORA</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#0f172a;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 10px 30px rgba(15,23,42,0.06);">
        <div style="background:linear-gradient(135deg,#0f172a,#1e293b);padding:24px 28px;color:#ffffff;">
            <div style="font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:#f87171;font-weight:700;">SIMORA Marketplace</div>
            <h1 style="margin:6px 0 0;font-size:20px;font-weight:800;">Reset Kata Sandi Akun</h1>
        </div>

        <div style="padding:28px;">
            <p style="margin:0 0 14px;font-size:15px;line-height:1.6;">
                Halo <strong>{{ $userName }}</strong>,
            </p>
            <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#475569;">
                Kami menerima permintaan untuk mengatur ulang kata sandi akun SIMORA Anda. Gunakan kode OTP berikut untuk melanjutkan proses reset password:
            </p>

            <div style="background:#fef2f2;border:1.5px dashed #e11d2e;border-radius:12px;padding:18px;text-align:center;margin:0 0 20px;">
                <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#991b1b;font-weight:700;margin-bottom:6px;">
                    Kode Verifikasi OTP
                </div>
                <div style="font-size:32px;font-weight:800;letter-spacing:8px;color:#e11d2e;font-family:monospace;">
                    {{ $otpCode }}
                </div>
            </div>

            <p style="margin:0 0 12px;font-size:13.5px;line-height:1.6;color:#475569;">
                Kode ini berlaku selama <strong>{{ $expiresInMinutes }} menit</strong> dan hanya dapat digunakan satu kali.
            </p>
            <p style="margin:0;font-size:13px;line-height:1.6;color:#64748b;">
                Jika Anda tidak merasa meminta reset kata sandi, abaikan email ini. Jangan berikan kode OTP kepada siapa pun termasuk pihak yang mengaku dari SIMORA.
            </p>
        </div>

        <div style="background:#f8fafc;padding:14px 28px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;text-align:center;">
            &copy; {{ date('Y') }} SIMORA — PT Bismillah S.Kom
        </div>
    </div>
</body>
</html>
