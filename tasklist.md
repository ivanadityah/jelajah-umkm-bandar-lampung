# Task List — Jelajah UMKM Bandar Lampung

| Informasi | Nilai |
|---|---|
| Status | Rencana pengerjaan MVP |
| Versi | 0.1 |
| Tanggal | 13 Desember 2026 |
| Acuan | [PRD](./PRD-Website-Katalog-UMKM-Bandar-Lampung.md) · [Design](./design.md) · [Structure](./structure.md) |

## Cara menggunakan

- Tandai `[x]` setelah pekerjaan benar-benar selesai.
- Kerjakan tugas P0 untuk MVP; P1 dapat dijadwalkan setelah rilis awal.
- Selesaikan keputusan dan data prasyarat sebelum menerbitkan peta atau profil publik.

## 0. Keputusan dan kesiapan konten

**Prioritas P0 · prasyarat untuk implementasi konten dan peta**

- [ ] Tetapkan pengelola katalog dan penanggung jawab akun admin.
- [ ] Sepakati kategori utama dan daftar wilayah yang dipakai sebagai filter.
- [ ] Tetapkan aturan bukti usaha aktif dan beroperasi di Bandar Lampung.
- [ ] Sepakati formulir izin publikasi untuk foto, kontak, alamat, dan koordinat lokasi.
- [ ] Pilih penyedia tile peta untuk development dan production; pastikan atribusi, batas penggunaan, dan konfigurasi tile-nya jelas.
- [ ] Hubungi/konfirmasi lima kandidat UMKM pada PRD: nama, produk/jasa, wilayah, status aktif, kontak publik, dan izin tampil.
- [ ] Verifikasi pin untuk tiga kandidat yang memiliki koordinat publik di PRD.
- [ ] Geocode dan konfirmasi titik Kallista Cookies serta Puspa Home Snack; gunakan wilayah umum atau titik layanan yang disetujui jika lokasi rumah tidak boleh ditampilkan.
- [ ] Tandai data yang belum diverifikasi agar tidak tampil sebagai profil atau marker publik.

## 1. Fondasi proyek

**Prioritas P0**

- [ ] Buat `frontend/` sebagai React + Vite JavaScript/JSX dan `backend/` sebagai Node.js + Express JavaScript ESM.
- [ ] Buat `package.json` terpisah, lockfile, perintah development/build/start, dan `.env.example` untuk kedua aplikasi.
- [ ] Tambahkan aturan `.gitignore` untuk `node_modules`, build, `.env`, log, dan file upload lokal.
- [ ] Atur Vite agar meneruskan request `/api` ke Express saat development.
- [ ] Hubungkan backend ke MySQL/MariaDB XAMPP dan pindahkan seluruh konfigurasi sensitif ke environment.
- [ ] Siapkan penanganan error dan logging backend yang konsisten.
- [ ] Buat shell aplikasi React, router halaman, header, footer, serta halaman not-found.
- [ ] Implementasikan token warna, tipografi, grid, tombol, input, label, dan focus state sesuai `design.md`.
- [ ] Buat prototipe layar utama di Stitch berdasarkan prompt desain, lalu selaraskan hasilnya dengan PRD dan `design.md` sebelum dipakai sebagai acuan implementasi.

## 2. Database dan data katalog

**Prioritas P0 · bergantung pada fondasi proyek dan keputusan/kesiapan konten**

- [ ] Buat migration awal untuk `umkm`, `categories`, `products_services`, `contacts`, `locations`, `media`, `submissions`, `corrections`, `admin_users`, `admin_sessions`, dan `audit_logs`.
- [ ] Tambahkan relasi, indeks untuk slug/kategori/wilayah/status, dan batasan nilai yang diperlukan.
- [ ] Simpan izin publikasi lokasi secara terpisah dari koordinat dan alamat.
- [ ] Simpan tingkat presisi lokasi (`exact` atau `area`), sumber koordinat, serta waktu verifikasi.
- [ ] Buat seed kategori dan wilayah yang telah disepakati.
- [ ] Buat seed lima kandidat UMKM dari PRD dengan status draft sampai konten dan izin diverifikasi.
- [ ] Pastikan seed yang koordinatnya belum dikonfirmasi tidak menghasilkan marker presisi.

## 3. Backend API dan moderasi

**Prioritas P0 · bergantung pada skema database**

- [ ] Implementasikan `GET /api/v1/umkm` dengan pencarian, filter kategori/wilayah, pagination, dan hanya profil yang dipublikasikan.
- [ ] Implementasikan `GET /api/v1/umkm/:slug`, `GET /categories`, dan `GET /regions`.
- [ ] Bentuk respons API konsisten untuk data, pagination, validasi, dan error.
- [ ] Keluarkan alamat/koordinat hanya sesuai izin publik pemilik; jangan kirim koordinat presisi yang belum diverifikasi.
- [ ] Implementasikan `POST /submissions` dan `POST /corrections` dengan validasi, pembatasan spam, dan status antrean.
- [ ] Implementasikan login/logout admin dengan sesi server, hash kata sandi, cookie aman, dan pembatasan percobaan login.
- [ ] Implementasikan endpoint admin untuk melihat antrean, menyetujui/menolak pengajuan, memperbarui profil, dan mengubah status publikasi.
- [ ] Catat perubahan admin dan keputusan moderasi di audit log.
- [ ] Amankan upload foto: validasi tipe/ukuran, simpan di luar public webroot, dan gunakan nama file acak.
- [ ] Konfigurasikan CORS/origin dan header keamanan untuk domain aplikasi yang dipilih.

## 4. Frontend katalog publik

**Prioritas P0 · bergantung pada shell dan endpoint katalog**

- [ ] Buat beranda dengan hero, pencarian cepat, kategori, UMKM pilihan, cerita lokal, dan ajakan mendaftarkan usaha.
- [ ] Buat kartu UMKM dengan foto/fallback, nama, kategori, ringkasan produk/jasa, wilayah, status yang relevan, dan tautan detail.
- [ ] Buat pencarian berdasarkan nama usaha, produk/jasa, dan deskripsi.
- [ ] Buat filter kategori dan wilayah serta tindakan hapus filter.
- [ ] Simpan pencarian/filter penting di query URL agar hasil dapat dibagikan.
- [ ] Buat keadaan loading, error, hasil kosong, dan foto yang gagal dimuat.
- [ ] Buat halaman detail UMKM dengan deskripsi, produk/jasa, kontak, jam operasional, alamat, tautan peta, dan tanggal pembaruan jika tersedia.
- [ ] Tampilkan tombol WhatsApp, telepon, media sosial, atau petunjuk arah hanya jika kanalnya tersedia dan disetujui.
- [ ] Buat tautan navigasi dari marker maupun kartu menuju profil UMKM.

## 5. Peta interaktif

**Prioritas P0 · bergantung pada penyedia tile, API, dan koordinat terverifikasi**

- [ ] Integrasikan Leaflet dan React Leaflet; muat CSS Leaflet dan konfigurasi tile/atribusi dari environment.
- [ ] Buat layout katalog desktop dua panel: daftar di kiri dan peta di kanan.
- [ ] Buat mode Daftar/Peta untuk layar ponsel.
- [ ] Tampilkan marker hanya untuk lokasi publik yang disetujui dan telah diverifikasi.
- [ ] Saat marker di-hover atau mendapat fokus keyboard, tampilkan nama UMKM dan alamat/wilayah.
- [ ] Saat marker diklik atau diketuk, buka ringkasan dengan kategori dan tautan “Lihat detail”.
- [ ] Sinkronkan marker terpilih dengan kartu daftar; gunakan bottom sheet untuk ringkasan marker di ponsel.
- [ ] Tampilkan kontrol zoom, keadaan kosong, status lokasi belum tersedia, dan fallback daftar ketika peta gagal dimuat.
- [ ] Pastikan atribusi peta terlihat dan tidak tertutup panel/kontrol.
- [ ] Tambahkan marker clustering sebagai P1 jika jumlah titik mulai padat.

## 6. Pengajuan dan koreksi informasi

**Prioritas P0 · bergantung pada endpoint submissions/corrections**

- [ ] Buat formulir pengajuan UMKM: identitas, kategori, produk/jasa, wilayah, kontak, foto, dan lokasi.
- [ ] Buat pilihan lokasi publik: alamat lengkap, wilayah umum, atau titik layanan/pengambilan yang disetujui.
- [ ] Minta persetujuan terpisah untuk setiap kontak, foto, dan titik lokasi yang akan ditampilkan.
- [ ] Jelaskan bahwa pengajuan ditinjau admin sebelum diterbitkan.
- [ ] Buat keadaan validasi per kolom, pengiriman berhasil, dan pengiriman gagal.
- [ ] Tambahkan tautan/formulir koreksi pada halaman detail UMKM.
- [ ] Beri konfirmasi kepada pengirim bahwa koreksi/pengajuan masuk ke peninjauan.

## 7. Panel admin

**Prioritas P0 · bergantung pada autentikasi dan endpoint moderasi**

- [ ] Buat halaman login admin dan proteksi rute panel.
- [ ] Buat daftar antrean pengajuan/koreksi dengan status dan waktu masuk.
- [ ] Buat tampilan detail pengajuan untuk meninjau konten, sumber, izin, dan pin lokasi.
- [ ] Tambahkan tindakan minta klarifikasi, setujui, tolak, simpan sebagai draft, dan sembunyikan profil.
- [ ] Buat formulir edit profil, kategori, produk/jasa, kontak, alamat, status verifikasi, dan koordinat.
- [ ] Tampilkan sumber dan status verifikasi koordinat agar admin tidak menerbitkan pin perkiraan sebagai pin presisi.
- [ ] Tampilkan riwayat perubahan penting dari audit log.
- [ ] Tambahkan aksi logout dan keadaan sesi berakhir.

## 8. React Bits dan gerak

**Prioritas P1 · tidak menghalangi fitur katalog inti**

- [ ] Pilih varian JavaScript + CSS untuk komponen React Bits yang digunakan.
- [ ] Tambahkan `Animated Content` hanya pada pembuka cerita/section beranda; pasang GSAP hanya jika komponen tersebut dipakai.
- [ ] Tambahkan `Carousel` untuk UMKM pilihan/cerita hanya jika tersedia beberapa item; pasang dependency yang dicantumkan komponen bila dipakai.
- [ ] Simpan source komponen terpilih di `frontend/src/components/reactbits/`.
- [ ] Sediakan fallback statis dan hormati `prefers-reduced-motion`.
- [ ] Hindari efek berat pada hasil pencarian, form, peta, dan halaman detail.

## 9. Privasi, SEO, dan analitik

**Prioritas P0 untuk kesiapan publikasi**

- [ ] Tulis halaman kebijakan privasi, aturan pengajuan, dan kanal permintaan koreksi/penghapusan.
- [ ] Sediakan metadata judul/deskripsi dan URL slug yang mudah dibagikan untuk profil UMKM.
- [ ] Tambahkan sitemap dan aturan indexing untuk halaman publik; cegah halaman admin dan draft masuk indeks.
- [ ] Pasang analitik agregat untuk tampilan profil, pencarian tanpa hasil, filter, interaksi marker, dan klik kontak.
- [ ] Jangan mengirim isi pesan, nomor pengunjung, atau data sensitif yang tidak dibutuhkan ke analitik.
- [ ] Optimalkan ukuran gambar dan atur fallback jika foto tidak tersedia.
- [ ] Pastikan tanggal pembaruan, status verifikasi, kontak, dan lokasi ditampilkan sesuai data sebenarnya.

## 10. Rilis MVP

**Prioritas P0 · bergantung pada semua tugas P0 di atas**

- [ ] Tentukan domain dan model hosting untuk aset frontend, API Node, database, serta penyimpanan foto.
- [ ] Konfigurasikan frontend production untuk menggunakan API same-origin atau reverse proxy yang aman.
- [ ] Konfigurasikan variabel production, TLS/HTTPS, akun database dengan hak minimum, session secret, dan backup database.
- [ ] Pilih penyedia tile yang sesuai kebutuhan production dan catat atribusinya.
- [ ] Muat hanya profil dan marker yang sudah disetujui; pastikan lima kandidat seed memiliki status publikasi yang tepat.
- [ ] Siapkan akses admin dan proses operasional untuk meninjau pengajuan serta koreksi.
- [ ] Terbitkan halaman kebijakan, informasi pengelola, dan kanal pelaporan sebelum katalog dibuka untuk umum.

## 11. Backlog setelah MVP

**Prioritas P1 · dikerjakan bila kebutuhan dan kapasitas pengelolaan mendukung**

- [ ] Pengurutan hasil berdasarkan nama atau waktu pembaruan.
- [ ] Filter jam buka atau kisaran harga setelah datanya konsisten.
- [ ] Pengingat konfirmasi data berkala untuk pemilik UMKM.
- [ ] Kriteria dan rotasi label “unggulan” yang transparan.
- [ ] Marker clustering pada area dengan banyak usaha.

## Kriteria selesai MVP

- [ ] Pengunjung dapat menemukan UMKM lewat pencarian, filter, daftar, dan peta.
- [ ] Marker menampilkan nama dan lokasi saat hover/fokus; ketukan berfungsi pada perangkat sentuh.
- [ ] Profil memuat informasi yang tersedia dan tautan kontak yang benar.
- [ ] Tidak ada pengajuan atau koreksi yang terbit otomatis sebelum ditinjau admin.
- [ ] Admin dapat mengelola status profil serta meninjau izin dan koordinat lokasi.
- [ ] Lokasi presisi hanya diterbitkan setelah verifikasi dan persetujuan pemilik.
- [ ] Peta memiliki atribusi, alternatif daftar, dan fallback bila gagal dimuat.
- [ ] Situs nyaman digunakan di ponsel, berbahasa Indonesia, serta memiliki kebijakan dan kanal pengelola.
