<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color:#263a2f; background:#f7f6f1; padding:24px;">
    <div style="max-width:480px; margin:0 auto; background:#fff; border-radius:12px; padding:28px; border:1px solid #e5e8df;">
        <h2 style="margin:0 0 12px; color:#365b45;">PetHaven</h2>
        <p>Halo {{ $user->name }},</p>
        <p>Gunakan kode berikut untuk menyelesaikan proses masuk ke akun PetHaven Anda:</p>
        <p style="font-size:34px; letter-spacing:8px; font-weight:bold; text-align:center; margin:24px 0; color:#365b45;">{{ $kode }}</p>
        <p>Kode berlaku selama <strong>{{ $menit }} menit</strong> dan hanya dapat digunakan satu kali.</p>
        <p style="color:#788176; font-size:13px;">Jika Anda tidak merasa mencoba masuk, abaikan email ini dan segera ganti kata sandi Anda. Jangan bagikan kode ini kepada siapa pun.</p>
    </div>
</body>
</html>
