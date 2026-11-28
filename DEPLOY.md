# Panduan Deploy Gratis — Aplikasi Ceklis Penerbitan SPM

Panduan langkah demi langkah untuk men-deploy **Aplikasi Generator Ceklis Penerbitan SPM** secara gratis ke **Render.com** (Web Service berbasis Docker) menggunakan database PostgreSQL cloud (**Neon.tech** atau **Supabase**).

---

## Prasyarat

- Akun **GitHub** (untuk menyimpan source code).
- Akun **Neon.tech** (direkomendasikan) atau **Supabase** (untuk database PostgreSQL gratis).
- Akun **Render.com** (untuk hosting aplikasi Laravel via Docker).

---

## Langkah 1: Buat Database PostgreSQL Gratis

### Opsi A: Neon.tech *(Direkomendasikan)*
Neon mendukung koneksi **IPv4 secara langsung**, sehingga langsung kompatibel dengan Render.com tanpa konfigurasi tambahan.

1. Daftar / masuk ke [https://neon.tech](https://neon.tech) lalu klik **New Project**.
2. Isi nama project (misal `ceklis-spm`), pilih region terdekat (misal **Singapore / ap-southeast-1**), lalu klik **Create Project**.
3. Pada dashboard project, buka tab **Connection Details** dan catat parameter berikut:
   - `DB_HOST` (contoh: `ep-xxxx-pooler.ap-southeast-1.aws.neon.tech`)
   - `DB_PORT` (`5432`)
   - `DB_DATABASE` (biasanya `neondb`)
   - `DB_USERNAME` (biasanya `neondb_owner`)
   - `DB_PASSWORD`
   - `DB_SSLMODE` (`require`)

### Opsi B: Supabase *(Wajib Gunakan Connection Pooler)*
> **Penting:** Layanan *Free Tier* Render.com hanya mendukung jaringan keluar **IPv4**, sedangkan koneksi *Direct* Supabase menggunakan **IPv6**. Karena itu, Anda **wajib** memakai alamat **Connection Pooler (Session / Transaction Pooler)** dari Supabase.

1. Daftar / masuk ke [https://supabase.com](https://supabase.com) lalu klik **New Project**.
2. Pilih region **Singapore (ap-southeast-1)** dan buat password database yang kuat.
3. Buka menu **Project Settings → Database → Connection String → Session Pooler** (pastikan mode *IPv4 compatible*).
4. Catat `Host`, `Port` (`5432` untuk Session Pooler atau `6543` untuk Transaction Pooler), `Database` (`postgres`), `User` (format `postgres.<project-ref>`), dan `Password`, serta set `DB_SSLMODE=require`.

---

## Langkah 2: Push Repository ke GitHub

Pastikan file `.env` lokal **tidak** ikut ter-commit (sudah diabaikan oleh `.gitignore`). Jalankan perintah berikut di root folder project:

```bash
git init
git add .
git commit -m "Siap deploy Aplikasi Ceklis Penerbitan SPM"
git branch -M main
git remote add origin https://github.com/USERNAME_ANDA/nama-repo-spm.git
git push -u origin main
```

---

## Langkah 3: Deploy Web Service (Docker) di Render.com

1. Masuk ke [https://dashboard.render.com](https://dashboard.render.com).
2. Klik **New + → Web Service**.
3. Pilih **Build and deploy from a Git repository**, lalu hubungkan repository GitHub Anda.
4. Isi konfigurasi layanan:
   - **Name:** `ceklis-spm` *(atau sesuai keinginan)*
   - **Region:** `Singapore` *(terdekat dengan Indonesia & database)*
   - **Branch:** `main`
   - **Runtime:** `Docker` *(Render otomatis mendeteksi `Dockerfile` di root project)*
   - **Instance Type:** `Free`
5. Buka bagian **Advanced → Health Check Path**, lalu isi:
   ```text
   /up
   ```
6. Buka bagian **Environment Variables**, lalu tambahkan variabel sesuai template `.env.production.example`:

   | Key | Nilai |
   | :--- | :--- |
   | `APP_NAME` | `Ceklis SPM` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | *(generate dari lokal dengan `php artisan key:generate --show`)* |
   | `APP_URL` | `https://<nama-service-anda>.onrender.com` |
   | `LOG_CHANNEL` | `stderr` |
   | `DB_CONNECTION` | `pgsql` |
   | `DB_HOST` | *(Host dari Neon / Supabase Pooler)* |
   | `DB_PORT` | `5432` |
   | `DB_DATABASE` | *(Nama database dari Neon / Supabase)* |
   | `DB_USERNAME` | *(Username dari Neon / Supabase)* |
   | `DB_PASSWORD` | *(Password dari Neon / Supabase)* |
   | `DB_SSLMODE` | `require` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `sync` |
   | `SEED_ON_BOOT` | `true` |

   > **Cara generate `APP_KEY` di komputer lokal:**
   > ```bash
   > php artisan key:generate --show
   > ```
   > Salin seluruh hasilnya (diawali `base64:...`) ke variabel `APP_KEY` di Render.

7. Klik **Create Web Service**. Render akan membangun image Docker (build Vite + Composer + ekstensi PHP) lalu otomatis menjalankan migrasi dan seeder awal melalui `docker/entrypoint.sh`.

---

## Langkah 4: Langkah Wajib Pasca-Deploy

1. **Login Pertama Kali:**
   Buka `https://<nama-service-anda>.onrender.com` dan masuk dengan akun Admin bawaan:
   - **Email:** `admin@spm.local`
   - **Password:** `admin123`
   *(Akun staf bawaan: `user@spm.local` / `user123`)*

2. **Segera Ganti Password Default:**
   - Masuk ke menu **Profile** atau **Manajemen User** lalu ubah password akun `admin@spm.local` dan `user@spm.local` menjadi password yang kuat.

3. **Matikan `SEED_ON_BOOT`:**
   - Kembali ke Dashboard Render → **Environment** → ubah `SEED_ON_BOOT` dari `true` menjadi `false`, lalu klik **Save Changes**.
   - Hal ini mencegah proses seeding berjalan ulang setiap container restart.

4. **Catatan Cold Start (Paket Gratis Render):**
   - Pada paket **Free**, Render akan menidurkan (*spin down*) container setelah **15 menit tidak ada aktivitas**.
   - Ketika dibuka kembali setelah tidur, akses pertama membutuhkan waktu sekitar **30–50 detik** (*cold start*) hingga aplikasi siap digunakan kembali. Data tetap aman tersimpan di PostgreSQL cloud.
   - Seluruh file PDF dan Word (`.docx`) di-generate *on-the-fly* langsung ke browser tanpa disimpan di disk server, sehingga penggunaan disk dan database tetap sangat hemat.
