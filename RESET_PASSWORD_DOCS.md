# Dokumentasi Fitur Reset Password

## 📧 Alur Kerja Reset Password

### 1. **User Lupa Password**
   - User klik link "Lupa Password?" di halaman login
   - Diarahkan ke `/forgot-password`

### 2. **Submit Email**
   - User masukkan email terdaftar
   - Sistem generate random token
   - Token disimpan di database (kolom: `reset_token`, `reset_token_expires_at`)
   - **Email dikirim** ke alamat user dengan link reset

### 3. **Klik Link dari Email**
   - User buka email dan klik "Reset Kata Sandi Saya"
   - Atau copy-paste link ke browser
   - Diarahkan ke `/reset-password/{token}`

### 4. **Form Reset Password**
   - User masukkan password baru (min 8 karakter)
   - Konfirmasi password
   - Submit form

### 5. **Selesai**
   - Token dihapus dari database
   - User bisa login dengan password baru

---

## ⚙️ Konfigurasi Email

### Untuk Development (Default) - Menggunakan Log
```
MAIL_MAILER=log
```
Email **tidak benar-benar dikirim**, tapi dicatat di:
```
storage/logs/laravel.log
```

### Untuk Testing/Production - Gunakan SMTP
Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com        # Contoh Google
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Gunung Lawu"
```

**Catatan**: Untuk Google, gunakan "App Password" bukan password biasa.

---

## 🧪 Testing Reset Password

### 1. **Cek Email di Log (Development)**
```bash
tail -f storage/logs/laravel.log
```

### 2. **Routes yang Tersedia**
```
GET  /forgot-password        → Tampilkan form lupa password
POST /forgot-password        → Process pengiriman email
GET  /reset-password/{token} → Tampilkan form reset password
POST /reset-password         → Process reset password
```

### 3. **Database Kolom Baru**
```sql
ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN reset_token_expires_at TIMESTAMP NULL;
```
*(Sudah otomatis dari migration)*

---

## 🔒 Keamanan

- ✅ Token berlaku **1 jam** saja
- ✅ Token direset setelah reset password berhasil
- ✅ Validasi email harus ada di database
- ✅ Password minimal 8 karakter
- ✅ Password dikonfirmasi (match check)

---

## 📝 File yang Dibuat/Diubah

### Baru:
- `app/Mail/ResetPasswordMail.php` → Mailable class
- `resources/views/emails/reset_password.blade.php` → Email template
- `database/migrations/2026_02_26_150858_add_password_reset_to_users_table.php` → Migration

### Diubah:
- `app/Http/Controllers/AuthController.php` → Tambah methods password reset
- `resources/views/auth/login.blade.php` → Link "Lupa Password?"
- `resources/views/auth/forgot_password.blade.php` → Form lupa password (baru)
- `resources/views/auth/reset_password.blade.php` → Form reset password (baru)
- `routes/web.php` → Routes baru

---

## 🎯 Tips Penting

1. **Durasi Token**: Ingin ubah durasi? Edit di `AuthController::processForgotPassword`:
   ```php
   $expiresAt = now()->addMinutes(30); // 30 menit
   // atau
   $expiresAt = now()->addDays(1); // 1 hari
   ```

2. **Sender Email**: Edit subject/sender di `ResetPasswordMail`:
   ```php
   subject: 'Reset Kata Sandi Akun Anda - Gunung Lawu',
   ```

3. **Email Template**: Customize di `resources/views/emails/reset_password.blade.php`

---

**Selesai! 🎉 Fitur reset password sudah siap digunakan.**
