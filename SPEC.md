# SPEC.md — Aplikasi Generator Ceklis Penerbitan SPM

## 1. Ringkasan Proyek

Aplikasi web berbasis **Laravel 11** untuk membuat, menyimpan riwayat (khusus data teks), dan mencetak ulang **Ceklis Penerbitan Surat Perintah Membayar (SPM)** dalam format **PDF** dan **Word (.docx)**. Aplikasi diakses secara online dengan sistem autentikasi terbatas (Role Admin & User) dan dirancang agar dapat di-deploy secara gratis di Render.com menggunakan database PostgreSQL cloud (Supabase/Neon).

---

## 2. Tech Stack & Arsitektur

- **Backend & Frontend:** Laravel 11, Blade, Tailwind CSS, Alpine.js
- **Autentikasi:** Laravel Breeze (Blade stack). **WAJIB menonaktifkan registrasi publik** (`/register` dihapus/diblokir).
- **Database:** PostgreSQL (kompatibel lokal & cloud Supabase/Neon).
- **Generator PDF:** `barryvdh/laravel-dompdf` (HTML/CSS khusus cetak).
- **Generator Word (.docx):** `phpoffice/phpword` secara **programatik** (tanpa file template eksternal agar ukuran kertas A4/F4 dan penggabungan 2 halaman berjalan dinamis).
- **Deployment:** Docker (`Dockerfile`) siap deploy ke Render.com (Free Web Service).
- **Kebijakan Penyimpanan (Hemat DB & Disk):** Sistem **TIDAK BOLEH** menyimpan file `.pdf` atau `.docx` di server/database. Semua file di-generate _on-the-fly_ (streaming download) langsung dari data teks/JSON di database.

---

## 3. Autentikasi & Manajemen Role

Tambahkan kolom `role` (`enum` atau `string`: `admin`, `user`, default `user`) pada tabel `users`.

### Aturan Akses:

1. **Admin (`role = admin`):**
    - Memiliki akses penuh ke fitur Generator & Riwayat SPM.
    - Memiliki menu khusus **Manajemen User** (CRUD: Tambah, Edit, Reset Password, Hapus akun user). Admin tidak boleh menghapus akunnya sendiri yang sedang login.
2. **User (`role = user`):**
    - Hanya bisa mengakses fitur Generator & Riwayat SPM.
    - Tidak bisa mengakses rute Manajemen User (lindungi dengan middleware `admin`).
3. **Database Seeder Awal (`DatabaseSeeder`):**
    - **1 Akun Admin:** `name: Administrator`, `email: admin@spm.local`, `password: admin123`, `role: admin`.
    - **1 Akun User:** `name: Staf Keuangan`, `email: user@spm.local`, `password: user123`, `role: user`.

---

## 4. Skema Database

### Tabel `spm_documents`

| Kolom                       | Tipe              | Keterangan                                                                      |
| :-------------------------- | :---------------- | :------------------------------------------------------------------------------ |
| `id`                        | `bigIncrements`   | Primary key                                                                     |
| `user_id`                   | `foreignId`       | Relasi ke `users.id` (`cascadeOnDelete`)                                        |
| `jenis_surat`               | `string`          | Nilai: `surat_1`, `surat_2`, atau `keduanya`                                    |
| `ukuran_kertas`             | `string`          | Default `A4`. Nilai: `A4` atau `F4`                                             |
| `judul_ringkas`             | `string`          | Diambil otomatis dari Nama Kegiatan untuk memudahkan pencarian di tabel riwayat |
| `data_surat_1`              | `json` (nullable) | Menyimpan seluruh inputan teks, angka, dan ceklis Surat 1                       |
| `data_surat_2`              | `json` (nullable) | Menyimpan seluruh inputan teks, angka, dan ceklis Surat 2                       |
| `created_at` / `updated_at` | `timestamps`      | Waktu pembuatan & pembaruan                                                     |

### Struktur JSON `data_surat_1`

```json
{
    "kategori": ["PERJALANAN DINAS"],
    "ceklis": {
        "1": "A",
        "2": "TA",
        "...": "...",
        "18": "TP"
    },
    "kotak_status": {
        "cetak_spp_spm": "",
        "perbaikan": "",
        "paraf": ""
    },
    "keuangan": {
        "kode_nama_kegiatan": "",
        "pagu": 0,
        "spm_sebelumnya": 0,
        "spm_sekarang": 0,
        "jumlah": 0,
        "sisa": 0
    },
    "uraian_pejabat": {
        "kasubbag": "",
        "sekretaris": "",
        "pa_kpa": ""
    }
}

// data json 2
{
  "ceklis": {
    "1": "A", "...": "...", "24": "TP", "25": "", "26": ""
  },
  "item_tambahan": {
    "25": "",
    "26": ""
  },
  "kotak_status": {
    "spp_spm": "",
    "perbaikan": "",
    "paraf": ""
  },
  "keuangan": {
    "nama_kegiatan": "",
    "pagu": 0,
    "spm_sebelumnya": 0,
    "spm_sekarang": 0,
    "jumlah": 0,
    "sisa": 0
  },
  "uraian_pejabat": {
    "kasubbag": "",
    "sekretaris": "",
    "pa_kpa": ""
  }
}
```

---

## 6. Spesifikasi Detail Isi & Tata Letak Cetak

### Pengaturan Kertas:

- **A4:** `210 mm x 297 mm`
- **F4 (Folio):** `215 mm x 330 mm`
- **Mode `Keduanya`:** Digabung dalam **1 file tunggal** berisi **2 halaman** (Halaman 1 = Surat 1, Page Break, Halaman 2 = Surat 2).
- **Aturan Layout Cetak:** Setiap surat wajib muat rapi dalam **1 halaman penuh** (tidak boleh terpotong ke halaman berikutnya).

---

### DOKUMEN 1: Surat 1 (Perjalanan Dinas, Honorarium)

- **Header (Rata Tengah, Tebal):**
    - `CEKLIS PENERBITAN SURAT PERINTAH MEMBAYAR (SPM)`
    - `PERJALANAN DINAS, HONORARIUM`
- **Blok Kategori (3 Kotak di Kiri Atas, dicentang `✓` jika dipilih):**
    - `[ ] BELANJA BARANG DAN JASA`
    - `[ ] PERJALANAN DINAS`
    - `[ ] HONORARIUM`
- **Daftar Ceklis (18 Poin, 2 Kolom: Kiri nomor + uraian, Kanan nomor + `A / TA / TP`):**
    1. `Pengantar SP2D`
    2. `SPP Lengkap`
    3. `SPT-JM`
    4. `SPT-JB`
    5. `Daftar Nominatif Perjalanan Dinas / Honorarium`
    6. `SPPD Lengkap`
    7. `Surat Tugas`
    8. `Bukti - bukti Perjalanan Dinas`
    9. `Dokumentasi`
    10. `Laporan Perjalanan Dinas`
    11. `Kwitansi`
    12. `Taksasi (Rincian Biaya Perjalanan Dinas)`
    13. `SK Kadis`
    14. `Notulen Rapat`
    15. `E - Billing`
    16. `DPA`
    17. `SPD`
    18. `Surat Pernyataan SPM LS`
- **Gaya Penandaan `A / TA / TP` Surat 1 (TANPA Coretan):**
    - Opsi yang dipilih diberi **kotak/border tipis & cetak tebal** (pada PDF pakai CSS border; pada Word pakai cetak tebal + tanda kurung kotak atau shading/border, misal `[A] / TA / TP` atau kotak highlight), tanpa mencoret opsi lain.
- **3 Kotak Status Kecil (Rata Kanan di bawah item 18):**
    - `Cetak SPP/SPM` | `Perbaikan` | `Paraf` (dengan ruang kosong di bawah label untuk isi/paraf).
- **Tabel Keuangan Surat 1:**
    - Kolom:
        1. `Kode Kegiatan / Nama Pekerjaan`
        2. `Pagu Rekening Belanja / Kontrak`
        3. `SPM (Rp)` _(header gabungan untuk 3 sub-kolom: `Sebelumnya` | `Sekarang` | `Jumlah`)_
        4. `Sisa Dana (Rp)` _(kolom terpisah di tingkat atas)_
- **Tabel Pejabat Pemeriksa Surat 1:**
    - Header: `No` | `PEJABAT YANG MEMERIKSA` | `URAIAN` | `TANDA TANGAN`
    - Baris 1: `1` | `Kepala Sub Bagian Keuangan Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel`
    - Baris 2: `2` | `Sekretaris Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel`
    - Baris 3: `3` | `Pengguna Anggaran / Kuasa Pengguna Anggaran Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel`

---

### DOKUMEN 2: Surat 2 (Belanja Barang dan Jasa)

- **Header (Rata Tengah, Tebal):**
    - `CEKLIS PENERBITAN SPM` _(Catatan: teks tulisan tangan di pojok kiri atas kertas fisik tidak ikut dicetak; label "Belanja Barang dan Jasa" hanya tampil di UI aplikasi)._
- **Daftar Ceklis (26 Baris; Kiri nomor + uraian, Kanan nomor + 3 kolom kotak terpisah berheader `A`, `TA`, `TP`):**
    1. `Pengantar SP2D`
    2. `Permohonan Rekanan`
    3. `Disposisi Atas Surat Permohonan Rekanan Dari KPA`
    4. `Ringkasan Kontrak`
    5. `SPT - JM (Pernyataan Mutlak)`
    6. `Rincian Pajak`
    7. `SPT - JB (Pernyataan Belanja)`
    8. `Faktur / E-Billing Pajak`
    9. `NPWP Rekanan / Dinas`
    10. `Pernyataan Rekening`
    11. `Referensi Bank`
    12. `BA Pembayaran`
    13. `Kwitansi Rekanan & Dinas`
    14. `Rincian U M K`
    15. `Surat Pernyataan U M K`
    16. `BA Fisik / Buku Laporan`
    17. `BPJS Ketenaga Kerjaan`
    18. `Kontrak`
    19. `Pernyataan SPM-LS Pihak Ketiga`
    20. `Pernyataan Kelengkapan Adm Oleh PPK`
    21. `Foto Pek / Daftar Hadir`
    22. `BAST (PHO / FHO / Buku Laporan)`
    23. `SPP`
    24. `Fotocopy SP2D Pembayaran Sebelumnya`
    25. _(Baris kosong — teks opsional dari input user)_
    26. _(Baris kosong — teks opsional dari input user)_
- **Gaya Penandaan `A`, `TA`, `TP` Surat 2:**
    - Tampilkan tanda centang (`✓`) di dalam kotak kolom yang dipilih.
- **3 Kotak Status Kecil (di bawah daftar ceklis):**
    - `SPP/SPM` | `Perbaikan` | `Paraf` (masing-masing berbentuk kotak dengan garis pemisah label di atas dan ruang isi di bawah).
- **Tabel Keuangan Surat 2:**
    - Kolom:
        1. `Nama Kegiatan / Pekerjaan`
        2. `Pagu Agg / Kontrak`
        3. `SPM (Rp.)` _(header gabungan untuk 4 sub-kolom: `Sebelumnya` | `Sekarang` | `Jumlah` | `Sisa`)_
- **Tabel Pejabat Pemeriksa Surat 2:**
    - Header: `Pejabat Pemeriksa` | `Uraian` | `Tanda Tangan` _(tanpa kolom No)_
    - Baris 1: `Ka Sub Bag Keu`
    - Baris 2: `Sekretaris`
    - Baris 3: `PA / KPA`
- **Blok Keterangan & Catatan Kaki (Wajib tampil di bagian bawah Surat 2):**
    - `Keterangan : Proposal dilampirkan pada saat Pembayaran UMK / Pembayaran Pertama jika tidak ada UMK`
    - `Catatan :`
        - `A = Ada`
        - `TA = Tidak Ada`
        - `TP = Tidak Perlu`
    - `BPJS Ketenaga Kerjaan Dilampirkan Saat Permintaan UMK / Awal Pembayaran`

---

## 7. Tahapan Eksekusi (Jangan Melompati Tahap)

- **Tahap 1:** Setup Laravel 11, Breeze (matikan `/register`), kolom `role`, middleware `admin`, migrasi `spm_documents`, seeder 1 Admin + 1 User, dan CRUD Manajemen User (khusus Admin).
- **Tahap 2:** Controller & UI Riwayat SPM + Form Input dinamis (pilihan 3 mode, opsi A4/F4, kalkulasi otomatis, dan Smart Auto-Sync Alpine.js).
- **Tahap 3:** Generator **PDF** (`barryvdh/laravel-dompdf`) untuk Surat 1, Surat 2, dan Gabungan (A4 & F4).
- **Tahap 4:** Generator **Word (.docx)** (`phpoffice/phpword`) untuk Surat 1, Surat 2, dan Gabungan (A4 & F4).
- **Tahap 5:** Pembuatan `Dockerfile`, konfigurasi koneksi PostgreSQL production, dan panduan deploy ke Render.com.
