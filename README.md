# Jelajah UMKM Bandar Lampung

Website katalog PHP dan MySQL yang dapat dijalankan langsung melalui XAMPP. Tampilan mengikuti arah editorial hangat di `design.md` dan referensi Stitch. Katalog tidak memproses pesanan atau pembayaran.

## Menjalankan di XAMPP

1. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin/` dan pilih **Import**.
3. Pilih file `database.sql`, lalu tekan **Import**. File ini membuat database `jelajah_umkm`, skema katalog/pengajuan, kategori, serta lima profil contoh berstatus demo.
4. Buka `http://localhost/Elysot/senbonzakura/`.

Konfigurasi MySQL lokal berada di bagian awal `index.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`). Nilai awal mengikuti instalasi XAMPP standar: pengguna `root` tanpa password. Sesuaikan jika XAMPP lokal menggunakan kredensial berbeda.

## Data demo dan publikasi

Lima profil contoh ditandai **CONTOH** dan hanya digunakan untuk meninjau tampilan. Mereka berstatus `draft`, tidak punya kontak publik, dan tidak menghasilkan marker peta. Profil baru hanya tampil di katalog setelah kolom `status` menjadi `published`. Marker peta memerlukan koordinat, `location_verified = 1`, dan izin lokasi (`exact` atau `service_point`). Jangan mengubah status atau lokasi tanpa verifikasi dan persetujuan pemilik.

Formulir **Daftarkan usaha** memvalidasi kolom wajib dan menyimpan pengajuan ke tabel `submissions` dengan status `pending`; pengajuan tidak otomatis menjadi profil publik. Untuk meninjau antrean, gunakan phpMyAdmin pada tabel tersebut. Panel admin berada di luar cakupan tampilan awal.

## Isi halaman

- Beranda editorial, pencarian cepat, kategori, profil contoh, cerita lokal, dan ajakan mendaftar.
- Katalog daftar/peta dengan pencarian dan filter kategori/wilayah.
- Detail profil, formulir pengajuan, koreksi, tentang, serta privasi.
- Tata letak responsif, fokus keyboard, label formulir, dan preferensi reduced motion.

Leaflet dan tile OpenStreetMap dimuat dari layanan eksternal pada halaman katalog; atribusi tetap terlihat. Tanpa koneksi eksternal, tampilan daftar dan profil masih tersedia.
