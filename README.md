# 🗂️ Sistem Informasi Pengarsipan Dokumen — Dinas Pendidikan Sulawesi Tengah

Aplikasi web manajemen arsip digital berbasis **PHP Native** dan **MySQL** untuk mengelola registrasi dokumen/surat, klasifikasi arsip, retensi usia dokumen, penyimpanan berkas digital, serta rekapitulasi laporan pada **Dinas Pendidikan Provinsi Sulawesi Tengah**.

---

## ✨ Fitur Utama

### 📊 Dashboard & Monitoring Retensi Arsip
- **Ringkasan Status Dokumen:** Pemantauan cepat dokumen berdasarkan status siklus arsip (`Aktif`, `Inaktif`) serta keterangan tindak lanjut (`Permanen`, `Musnah`, `Dalam Penilaian`).
- **Pelacakan Kurun Waktu & Usia Arsip:** Pencatatan otomatis tanggal kurun waktu dokumen, selisih masa simpan, usia arsip, dan kondisi fisik berkas.

### 📝 Registrasi & Pengelolaan Arsip (`suratmasuk.php` & `fileku.php`)
- **Registrasi Dokumen Masuk:** Pencatatan nomor dokumen, nama dokumen, asal dokumen/tipe dokumen, kode klasifikasi, lokasi penyimpanan fisik, dan unggah berkas digital (PDF/gambar) ke direktori `file/penyimpanan/`.
- **Detail & Pratinjau Berkas (`detail_sm.php`, `lihat_file.php`):** Melihat detail metadata dokumen dan membuka lampiran file digital secara langsung di browser.
- **Pencarian Berkas Digital (`fileku.php`):** Pencarian arsip yang memiliki lampiran digital berdasarkan tahun, bulan, maupun tanggal kurun waktu dokumen.

### 🖨️ Rekapitulasi & Cetak Laporan (`laporansm.php` & `cetaklpsm.php`)
- **Filter Laporan:** Penyaringan data arsip berdasarkan periode atau status tertentu.
- **Cetak Laporan Siap Print:** Halaman format cetak laporan resmi yang dilengkapi kop dan identitas instansi.

### ⚙️ Pengaturan Master Data & Hak Akses (Role Supervisor)
- **Manajemen Pengguna (`user.php`):** Pengelolaan akun pengguna dengan pembagian hak akses berbasis level (`supervisor` dan pengguna/staf biasa).
- **Master Kode Klasifikasi (`klasifikasi.php`):** Pengelolaan kode klasifikasi arsip, judul klasifikasi, status retensi (`Permanen`/`Musnah`), dan selisih tahun simpan.
- **Master Tipe Dokumen (`tipe_dokumen.php`):** Pengelolaan kategori/jenis asal dokumen.
- **Profil Instansi (`instansi.php`):** Pengaturan identitas instansi, alamat, nama kepala dinas, kontak, serta logo yang tampil pada halaman login dan cetakan laporan.

---

## 🧰 Tech Stack

- **Backend:** PHP 8.x (Native Procedural & `mysqli`)
- **Database:** MySQL / MariaDB (`db_arsipku`)
- **Frontend & UI Template:** HTML5, CSS3/SCSS, JavaScript, Bootstrap 4 (**SB Admin 2**), Font Awesome
- **Tabel & Interaktivitas:** jQuery, DataTables (pencarian instan, paginasi, dan pengurutan tabel)

---
   ```bash
   git clone [https://github.com/ItsMeBIIMS/Arsip-website.git](https://github.com/ItsMeBIIMS/Arsip-website.git)
   cd Arsip-website
