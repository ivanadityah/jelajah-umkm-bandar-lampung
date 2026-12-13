# Design — Jelajah UMKM Bandar Lampung

| Informasi | Nilai |
|---|---|
| Status | Arah desain untuk MVP |
| Versi | 0.1 |
| Tanggal | 13 Desember 2026 |
| Acuan produk | [PRD Website Katalog UMKM Bandar Lampung](./PRD-Website-Katalog-UMKM-Bandar-Lampung.md), versi 0.2 |
| Referensi visual | [Delta Cafés](https://deltacafes.com/en) |

## 1. Arah desain

Jelajah UMKM terasa seperti majalah lokal yang mengajak orang menemukan usaha dan produk di Bandar Lampung. Halaman memakai foto yang kuat, judul editorial berukuran besar, pergantian bidang warna yang tenang, dan navigasi yang sederhana. Kesan tersebut mengambil inspirasi dari halaman Delta Cafés yang bercerita lewat hero fotografis, headline besar, rangkaian kategori/produk, dan bagian editorial yang berurutan.

Identitas Jelajah UMKM tetap berakar pada usaha lokal. Gunakan foto produk dan pemilik yang benar-benar mewakili UMKM Bandar Lampung, warna bumi yang hangat, dan bahasa Indonesia yang akrab. Hindari menyalin logo, komposisi khas, aset, atau identitas Delta Cafés.

### Prinsip visual

- **Foto memimpin halaman:** tampilkan tekstur produk, aktivitas membuat, dan suasana usaha dengan crop yang berani.
- **Editorial tetapi mudah dipindai:** headline besar membuka bagian; label, kategori, alamat, dan tombol tetap ringkas.
- **Hangat dan lokal:** warna kopi, gading, tanah liat, serta aksen hijau daun membantu menghubungkan ragam produk lokal.
- **Aksi tetap jelas:** cari, lihat profil, hubungi, dan buka petunjuk arah memiliki tampilan yang mudah dikenali.
- **Peta tetap mudah dibaca:** lapisan peta dibuat netral; warna merek dipakai untuk marker dan keadaan aktif.

## 2. Identitas visual

### Palet warna

| Token | Warna | Penggunaan |
|---|---|---|
| `ink` | `#241A16` | Teks utama dan latar gelap |
| `roast` | `#38241D` | Panel gelap dan footer |
| `paper` | `#F7F2E9` | Latar utama hangat |
| `surface` | `#FFFCF7` | Kartu, popover, dan formulir |
| `muted` | `#786B62` | Teks sekunder, metadata |
| `line` | `#DED5C9` | Garis batas dan pemisah |
| `chili` | `#B9362B` | Aksi utama, marker terpilih, sorotan |
| `saffron` | `#D39A3B` | Aksen kategori/produk tertentu |
| `leaf` | `#52664B` | Label produk segar dan penanda pendukung |
| `success` | `#286447` | Status berhasil |
| `error` | `#A52E28` | Pesan kesalahan |

Gunakan latar `paper` untuk katalog dan formulir, `ink`/`roast` untuk bagian pembuka atau editorial, serta `surface` untuk elemen yang perlu terangkat dari latar. Teks panjang tidak ditempatkan di atas foto tanpa lapisan kontras yang cukup. Teks pada tombol `chili` berwarna putih.

### Tipografi

- **Display dan headline:** Manrope, bobot 600–700. Gunakan ukuran besar, jarak huruf sedikit rapat, dan panjang baris pendek.
- **Isi dan antarmuka:** Inter, bobot 400–600. Prioritaskan keterbacaan alamat, jam buka, kategori, dan isi deskripsi.
- **Fallback:** `Arial, sans-serif` jika font web gagal dimuat.

| Gaya | Ukuran desktop | Ukuran ponsel | Penggunaan |
|---|---:|---:|---|
| Display | 64–88 px | 40–52 px | Headline hero dan pembuka cerita |
| H1 | 48–64 px | 36–44 px | Judul halaman |
| H2 | 36–48 px | 28–36 px | Judul bagian |
| H3 | 22–28 px | 20–24 px | Judul kartu dan subbagian |
| Body besar | 18–20 px | 17–18 px | Pengantar dan ringkasan |
| Body | 16 px | 16 px | Deskripsi dan formulir |
| Label/meta | 12–14 px | 12–14 px | Kategori, wilayah, status, tanggal |

Gunakan kalimat dengan kapitalisasi normal untuk isi. Huruf kapital penuh hanya untuk label pendek atau penanda bab editorial.

### Grid, jarak, dan bentuk

- Gunakan grid 12 kolom pada desktop, 6 kolom pada tablet, dan 4 kolom pada ponsel.
- Lebar konten maksimal sekitar 1440 px; jarak sisi layar 5–7vw di desktop dan 20–24 px di ponsel.
- Ikuti skala jarak 4, 8, 12, 16, 24, 32, 48, 64, dan 96 px.
- Kartu menggunakan radius 12–18 px; tombol dan kontrol menggunakan radius 999 px atau 10 px sesuai konteks.
- Gunakan garis tipis warna `line`; bayangan hanya untuk popover, menu, dan panel yang mengambang.
- Hindari tumpukan kartu yang terlalu padat. Beri jarak antarbab agar halaman terasa seperti rangkaian cerita.

## 3. Foto dan materi visual

- Pilih foto asli produk, tempat usaha, proses pembuatan, dan pemilik dengan persetujuan penggunaan.
- Hero dapat menggunakan satu foto lebar atau komposisi dua sampai tiga foto yang menggambarkan keragaman usaha lokal.
- Utamakan pencahayaan alami, tekstur, tangan yang sedang bekerja, serta detail produk. Hindari foto stok generik jika foto UMKM tersedia.
- Terapkan overlay gelap tipis hanya saat teks berada di atas foto; jaga produk tetap terlihat.
- Foto katalog menggunakan crop konsisten 4:3. Foto profil dapat memakai rasio 3:2 atau 16:9.
- Sediakan fallback warna `line`/`paper` dengan ikon sederhana ketika profil belum memiliki foto.
- Setiap gambar memiliki teks alternatif faktual. Jangan menambahkan lencana mutu atau klaim produk yang tidak dikonfirmasi.

## 4. Navigasi dan pola interaksi

### Header

- Header ringkas dengan logo/nama **Jelajah UMKM**, tautan **Jelajahi**, **Kategori**, **Tentang**, dan tombol **Daftarkan usaha**.
- Di beranda, header dapat transparan di atas hero lalu berganti menjadi `paper` saat halaman digulir.
- Di halaman dalam, gunakan header berlatar `paper` sejak awal.
- Ponsel memakai menu ringkas dan tombol daftar usaha yang tetap mudah ditemukan.

### Tombol

- **Primer:** latar `chili`, teks putih; untuk “Jelajahi UMKM”, “Hubungi via WhatsApp”, atau pengiriman formulir.
- **Sekunder:** latar transparan atau `surface`, garis `line`; untuk “Lihat detail” dan “Petunjuk arah”.
- **Tautan teks:** gunakan untuk navigasi pendukung, disertai affordance panah jika mengarah ke halaman lain.
- Tinggi area sentuh minimal 44 px. Tampilkan keadaan hover, fokus, aktif, nonaktif, dan loading.

## 5. Tata letak dan spesifikasi halaman

### Beranda

1. **Hero editorial:** foto lebar dengan overlay gelap lembut, label “Katalog UMKM Bandar Lampung”, headline **“Temukan rasa dan karya dari sekitar kita.”**, kalimat pengantar singkat, tombol **Jelajahi UMKM**, serta tautan sekunder **Daftarkan usaha**. Gunakan indikator slide hanya jika lebih dari satu cerita benar-benar tersedia.
2. **Pencarian cepat:** kolom pencarian besar bertuliskan “Cari produk, jasa, atau nama usaha” dengan tombol cari dan tautan ke semua kategori.
3. **Kategori pilihan:** deretan tile visual yang dapat digeser horizontal; tampilkan ikon/foto, nama kategori, dan jumlah usaha jika data jumlah valid.
4. **UMKM pilihan:** grid tiga kartu berukuran besar dengan foto, nama, kategori, wilayah, dan tombol lihat profil. Pilihan mengikuti aturan kurasi pada PRD.
5. **Cerita usaha lokal:** satu komposisi editorial foto dan kutipan/deskripsi pendek untuk menyoroti proses atau cerita usaha. Bagian ini bersifat ringan dan tidak menggeser fungsi katalog.
6. **Ajakan untuk pemilik:** bidang `roast` dengan judul **“Punya usaha di Bandar Lampung?”** dan tombol **Daftarkan usaha**.
7. **Footer:** navigasi inti, tentang katalog, kebijakan privasi, kanal kontak pengelola, dan atribusi foto bila diminta.

### Katalog dan peta

- Judul halaman **“Jelajahi UMKM lokal”** diikuti kolom pencarian yang tetap terlihat dan ringkasan jumlah hasil.
- Bar kontrol menampilkan filter **Kategori**, **Wilayah**, tombol **Daftar / Peta**, dan **Hapus filter** ketika filter aktif.
- Desktop: gunakan tata letak dua panel, daftar hasil di kiri (sekitar 42%) dan peta di kanan (sekitar 58%). Kedua panel dapat digulir secara mandiri; tinggi peta minimal 620 px atau mengikuti viewport.
- Ponsel: gunakan kontrol **Daftar / Peta** penuh lebar. Peta mengambil hampir seluruh area konten, sedangkan ringkasan marker terbuka sebagai bottom sheet.
- Daftar hasil menggunakan kartu kompak: foto 4:3, kategori, nama usaha, ringkasan produk/jasa, wilayah, serta status jika relevan.
- Tampilkan keadaan awal, hasil kosong, memuat, dan gagal dengan teks yang jelas dan tindakan pemulihan.

#### Gaya peta

- Gunakan peta dasar yang tenang dengan jalan dan nama wilayah berwarna netral. Hindari label yang lebih menonjol daripada marker.
- Marker normal berbentuk titik merah `chili` dengan lingkar luar putih. Marker fokus/terpilih membesar sedikit dan mendapat ring kontras.
- Hover atau fokus keyboard menampilkan popover putih: **nama UMKM** pada baris pertama, **alamat/wilayah** di baris kedua.
- Klik atau ketukan membuka popover yang lebih lengkap: foto kecil bila tersedia, nama, kategori, wilayah, dan tombol **Lihat detail**.
- Saat marker dipilih dari daftar, peta memusatkan marker terkait dan menampilkan popover; saat marker dipilih dari peta, kartu daftar yang sesuai diberi sorotan.
- Gunakan cluster untuk titik berdekatan jika jumlah listing bertambah. Jangan menampilkan pin presisi yang belum diverifikasi atau belum diizinkan pemilik.
- Sediakan tombol zoom, kontrol posisi awal/fit markers, dan keterangan bahwa lokasi mengikuti informasi yang disetujui pemilik.

### Detail UMKM

- Area atas memuat breadcrumb, label kategori, nama usaha besar, wilayah, dan tombol tindakan utama **Hubungi**.
- Foto utama tampil lebar dengan galeri kecil jika ada lebih dari satu foto.
- Susun konten menjadi dua kolom di desktop: detail produk/jasa dan deskripsi di kiri; kartu kontak, jam buka, alamat, dan peta kecil di kanan. Pada ponsel, susun vertikal dan tempatkan tombol kontak tetap mudah dijangkau.
- Sediakan informasi jam operasional, kisaran harga, tautan media sosial, petunjuk arah, serta tanggal pembaruan hanya jika datanya tersedia.
- Tautan tindakan yang tidak memiliki data tidak ditampilkan.
- Akhiri halaman dengan beberapa UMKM lain yang serupa berdasarkan kategori/wilayah.

### Pengajuan dan koreksi

- Gunakan formulir satu kolom dengan kelompok yang jelas: informasi usaha, produk/jasa, lokasi, kontak publik, dan persetujuan.
- Tandai kolom wajib, jelaskan mengapa kontak/lokasi diminta, dan jelaskan bahwa publikasi menunggu peninjauan admin.
- Pilihan publikasi lokasi: **alamat lengkap**, **wilayah umum saja**, atau **titik layanan lain**. Jangan default ke alamat rumah yang presisi.
- Setelah pengiriman, tampilkan layar konfirmasi dengan perkiraan tahapan berikutnya; jangan memberi janji waktu jika SLA belum disepakati.

## 6. Pola kartu dan konten

### Kartu UMKM

Urutan informasi:

1. Foto produk/usaha.
2. Kategori dan label terverifikasi jika statusnya ada.
3. Nama usaha.
4. Produk/jasa utama dalam satu kalimat.
5. Kecamatan/wilayah.
6. Tautan **Lihat detail**.

Kartu menjadi satu tautan utama yang dapat diakses keyboard. Tombol lain tidak diletakkan bertumpuk di dalam tautan kartu.

### Suara merek

- Gunakan Bahasa Indonesia yang hangat, konkret, dan menghormati pemilik usaha.
- Tulis nama produk dan wilayah secara spesifik. Hindari klaim seperti “terbaik”, “paling murah”, atau “asli” tanpa bukti yang disetujui.
- Contoh CTA: **Jelajahi UMKM**, **Lihat produk dan jasa**, **Hubungi pemilik**, **Buka petunjuk arah**, **Ajukan usaha**.
- Gunakan bentuk sapaan netral seperti “Anda” atau hilangkan kata ganti jika kalimat tetap jelas.

## 7. Responsif dan aksesibilitas

- Rancang dari lebar ponsel sekitar 360 px; jangan mengandalkan hover untuk tindakan atau informasi.
- Pertahankan keterbacaan teks, kontras yang memadai, fokus keyboard yang jelas, label formulir, dan teks alternatif foto.
- Peta harus memiliki kontrol keyboard dan alternatif daftar yang memberi akses ke informasi UMKM yang sama.
- Beri nama aksesibel pada kontrol zoom, tombol filter, tombol mode peta/daftar, dan marker.
- Hindari animasi berulang. Hormati preferensi `prefers-reduced-motion`.
- Animasi yang digunakan bersifat pendek dan fungsional: fade lembut saat konten muncul, transisi panel, dan skala kecil pada marker terpilih.

## 8. Gerak dan detail visual

- Hero boleh memakai transisi slide pelan; sediakan kontrol dan jangan mengubah konten terlalu cepat.
- Foto editorial dapat masuk dengan fade ringan saat terlihat.
- Hover kartu menaikkan kontras atau menggeser panah sedikit, tanpa mengubah ukuran grid.
- Peta memakai animasi pan/zoom bawaan dan popover tanpa gerak berlebihan.
- Semua transisi harus tetap nyaman pada koneksi rendah dan perangkat dengan pengurangan gerak aktif.

## 9. Batas MVP

- Buat satu beranda editorial, satu halaman katalog dengan daftar/peta, satu templat detail UMKM, dan formulir pengajuan/koreksi.
- Gunakan lima kandidat data awal yang tercantum di PRD untuk validasi tampilan. Publikasikan marker hanya setelah titik lokasi dan izin pemilik dikonfirmasi.
- Bagian cerita, carousel hero, dan pilihan unggulan boleh disembunyikan jika materi foto atau cerita belum tersedia; katalog tetap menjadi jalur utama.
- Tetap tanpa checkout, akun pelanggan, rating, ulasan, atau pesan internal sesuai batas PRD.

## 10. Checklist handoff desain

- Palet, tipografi, grid, skala jarak, radius, dan keadaan komponen terdokumentasi.
- Setiap halaman memiliki keadaan desktop dan ponsel.
- Peta mencakup keadaan marker normal, hover/fokus, dipilih, cluster, lokasi belum tersedia, hasil kosong, dan gagal dimuat.
- Persetujuan untuk foto, kontak publik, dan lokasi dipertimbangkan pada tampilan serta formulir.
- Konten lima kandidat sesuai sumber pada PRD; koordinat yang belum terverifikasi tidak ditampilkan sebagai pin presisi.
- Aset lokal memiliki izin penggunaan dan teks alternatif.
