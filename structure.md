# Structure & Tech Stack — Jelajah UMKM Bandar Lampung

| Informasi | Nilai |
|---|---|
| Status | Usulan struktur implementasi |
| Versi | 0.1 |
| Tanggal | 13 Desember 2026 |
| Bahasa kode | JavaScript (ES modules) dan JSX |
| Acuan produk | [PRD Website Katalog UMKM Bandar Lampung](./PRD-Website-Katalog-UMKM-Bandar-Lampung.md) |
| Acuan desain | [design.md](./design.md) |

## 1. Ringkasan arsitektur

Proyek dibagi menjadi dua aplikasi yang berkomunikasi melalui REST API JSON:

- **Frontend:** React + Vite, untuk halaman publik katalog, peta, profil UMKM, formulir, serta panel admin.
- **Backend:** Node.js + Express, untuk API, proses moderasi, validasi, autentikasi admin, dan akses database.
- **Database:** MySQL/MariaDB dari XAMPP untuk penyimpanan lokal.
- **Peta:** React Leaflet + Leaflet dengan penyedia tile yang dapat diganti melalui konfigurasi.

Browser tidak mengakses database secara langsung. Semua data dan perubahan melewati backend. Pada mode development, Vite berjalan di port `5173`, Express di `3000`, dan MariaDB XAMPP umumnya di `3306`; konfigurasi proxy Vite meneruskan `/api` ke backend.

```mermaid
flowchart LR
    Visitor[Pengunjung / Admin] --> FE[Frontend React + Vite]
    FE -->|REST JSON /api/v1| API[Backend Node.js + Express]
    API --> DB[(MySQL / MariaDB - XAMPP)]
    FE --> Map[React Leaflet + penyedia peta]
    FE --> External[WhatsApp / Instagram / Google Maps]
```

## 2. Tech stack

### Frontend

| Teknologi | Peran |
|---|---|
| JavaScript ES modules + JSX | Seluruh kode frontend ditulis dalam JavaScript; gunakan `.js` untuk modul biasa dan `.jsx` untuk komponen. |
| React | Komponen halaman dan antarmuka interaktif. |
| Vite | Development server, bundling, dan build statis. |
| React Router | Routing halaman katalog, detail UMKM, pengajuan, dan admin. |
| TanStack Query | Pengambilan, cache, status loading/error, dan pembaruan data API. |
| CSS biasa / CSS Modules | Styling berdasarkan token dari `design.md`; tidak memakai Tailwind sebagai default agar mudah menyelaraskan CSS React Bits. |
| React Leaflet + Leaflet | Peta dan marker UMKM di React. |
| React Hook Form + Zod | State formulir dan validasi sisi browser; server tetap memvalidasi ulang. |
| `fetch` | Klien HTTP ringan untuk REST API. |

Vite menyediakan template React berbasis JavaScript, dan React Router dapat dipasang pada aplikasi React yang dimulai dengan Vite. [Panduan Vite](https://vite.dev/guide/) · [Instalasi React Router](https://reactrouter.com/start/declarative/installation)

### Backend

| Teknologi | Peran |
|---|---|
| Node.js LTS | Runtime JavaScript untuk API. Gunakan versi LTS yang didukung saat implementasi dan kunci dependensi di lockfile. |
| Express.js | REST API, routing, middleware, dan penanganan error. |
| MySQL/MariaDB + `mysql2` | Database dan koneksi melalui driver Promise. Cocok dengan layanan database XAMPP. |
| SQL migrations dan seed scripts | Versi skema database dan data contoh yang dapat diulang. |
| Zod | Validasi payload/request di backend. |
| `express-session` + `bcrypt` | Sesi admin dan penyimpanan kata sandi dalam bentuk hash; session cookie memakai `HttpOnly`, `Secure` di HTTPS, dan `SameSite`. |
| `helmet` + `express-rate-limit` | Header perlindungan dasar dan pembatasan request pada rute sensitif/formulir publik. |
| `dotenv` | Membaca konfigurasi environment lokal dari `.env`. |

Express dipilih sebagai server API JavaScript terpisah; versi Node dan dependensi harus dikunci saat proyek mulai dibangun. [Dokumentasi instalasi Express](https://expressjs.com/en/starter/installing/)

### React Bits

React Bits digunakan untuk beberapa sentuhan gerak di frontend, bukan sebagai fondasi routing, data, atau peta. Library gratis ini menyediakan source komponen yang bisa diambil dan disesuaikan; situs resminya menyediakan pilihan JavaScript/TypeScript dan CSS/Tailwind. Untuk proyek ini, pilih **JavaScript + CSS (`JS-CSS`)** agar konsisten dengan stack dan design tokens. [Pengenalan React Bits](https://reactbits.dev/get-started/introduction)

Penggunaan yang disarankan:

- **Animated Content:** reveal lembut pada bagian editorial beranda, bukan pada daftar hasil atau informasi penting. Komponen ini mencantumkan GSAP sebagai dependency. [Dokumentasi Animated Content](https://www.reactbits.dev/animations/animated-content)
- **Carousel:** hanya untuk UMKM pilihan atau cerita di beranda jika tersedia beberapa item. Pertahankan kontrol keyboard, swipe, dan jeda autoplay; jangan memakai autoplay untuk informasi katalog inti. [Dokumentasi Carousel](https://www.reactbits.dev/components/carousel)
- Dependency tambahan hanya dipasang saat komponennya dipakai: `Animated Content` memerlukan `gsap`; `Carousel` mencantumkan `@hugeicons/react` dan `@hugeicons/core-free-icons`.
- Salin hanya komponen yang benar-benar dipakai ke `frontend/src/components/reactbits/`; jangan memasang semua efek atau menjadikan konten penting bergantung pada animasi.
- Ikuti lisensi komponen dan simpan atribusi jika diwajibkan. Komponen tidak boleh didistribusikan kembali sebagai paket aset terpisah.

React Bits menyarankan agar efek digunakan seperlunya, disesuaikan untuk ponsel, dan menghormati preferensi pengurangan gerak. [Pengenalan React Bits](https://reactbits.dev/get-started/introduction)

### Peta dan tile

React Leaflet menyediakan binding React untuk Leaflet, sedangkan Leaflet menjadi mesin peta dasarnya. [Instalasi React Leaflet](https://react-leaflet.js.org/docs/start-installation/)

- Tile URL dan atribusi diatur melalui environment/configuration, bukan ditanam di berbagai komponen.
- Jika memakai tile server OpenStreetMap standar, tampilkan atribusi terlihat (`© OpenStreetMap contributors`) dan patuhi aturan caching, referer, dan kapasitas layanan. Penggunaan layanan publik tidak menjamin SLA; untuk produksi, pilih penyedia tile yang sesuai kebutuhan atau self-host. [Kebijakan penggunaan tile OpenStreetMap](https://operations.osmfoundation.org/policies/tiles/)
- Jangan mengirim marker presisi ke browser jika lokasi belum diverifikasi atau pemilik hanya mengizinkan wilayah umum.

## 3. Struktur folder yang disarankan

```text
senbonzakura/
├─ PRD-Website-Katalog-UMKM-Bandar-Lampung.md
├─ design.md
├─ structure.md
├─ .gitignore
├─ frontend/
│  ├─ package.json
│  ├─ package-lock.json
│  ├─ index.html
│  ├─ vite.config.js
│  ├─ .env.example
│  ├─ public/
│  │  ├─ favicon.svg
│  │  └─ images/
│  └─ src/
│     ├─ main.jsx
│     ├─ App.jsx
│     ├─ app/
│     │  ├─ router.jsx
│     │  └─ queryClient.js
│     ├─ pages/
│     │  ├─ HomePage.jsx
│     │  ├─ CatalogPage.jsx
│     │  ├─ UmkmDetailPage.jsx
│     │  ├─ SubmitUmkmPage.jsx
│     │  ├─ AboutPage.jsx
│     │  └─ admin/
│     │     ├─ AdminLoginPage.jsx
│     │     ├─ AdminQueuePage.jsx
│     │     └─ AdminUmkmEditPage.jsx
│     ├─ features/
│     │  ├─ umkm/
│     │  │  ├─ components/
│     │  │  ├─ hooks/
│     │  │  └─ umkmApi.js
│     │  ├─ catalog/
│     │  │  ├─ components/
│     │  │  ├─ hooks/
│     │  │  └─ catalogState.js
│     │  ├─ map/
│     │  │  ├─ UmkmMap.jsx
│     │  │  ├─ UmkmMarker.jsx
│     │  │  ├─ MarkerPopup.jsx
│     │  │  ├─ MapControls.jsx
│     │  │  └─ mapConfig.js
│     │  ├─ submission/
│     │  │  ├─ UmkmSubmissionForm.jsx
│     │  │  └─ submissionSchema.js
│     │  └─ admin/
│     ├─ components/
│     │  ├─ layout/
│     │  │  ├─ SiteHeader.jsx
│     │  │  ├─ SiteFooter.jsx
│     │  │  └─ PageShell.jsx
│     │  ├─ ui/
│     │  │  ├─ Button.jsx
│     │  │  ├─ SearchField.jsx
│     │  │  ├─ FilterSelect.jsx
│     │  │  ├─ LoadingState.jsx
│     │  │  └─ EmptyState.jsx
│     │  └─ reactbits/
│     │     ├─ AnimatedContent.jsx
│     │     └─ Carousel.jsx
│     ├─ services/
│     │  ├─ httpClient.js
│     │  └─ routes.js
│     ├─ hooks/
│     ├─ utils/
│     ├─ assets/
│     └─ styles/
│        ├─ tokens.css
│        ├─ globals.css
│        ├─ map.css
│        └─ responsive.css
└─ backend/
   ├─ package.json
   ├─ package-lock.json
   ├─ .env.example
   ├─ src/
   │  ├─ server.js
   │  ├─ app.js
   │  ├─ config/
   │  │  ├─ env.js
   │  │  └─ database.js
   │  ├─ routes/
   │  │  ├─ index.js
   │  │  ├─ umkm.routes.js
   │  │  ├─ category.routes.js
   │  │  ├─ region.routes.js
   │  │  ├─ submission.routes.js
   │  │  └─ admin.routes.js
   │  ├─ controllers/
   │  ├─ services/
   │  ├─ repositories/
   │  ├─ validators/
   │  ├─ middleware/
   │  │  ├─ requireAdmin.js
   │  │  ├─ validateRequest.js
   │  │  ├─ rateLimiters.js
   │  │  └─ errorHandler.js
   │  ├─ db/
   │  │  ├─ pool.js
   │  │  ├─ migrations/
   │  │  └─ seeds/
   │  └─ utils/
   └─ storage/
      └─ uploads/  # lokal saja; tidak masuk Git dan tidak dieksekusi sebagai kode
```

Folder `features/` mengelompokkan kode berdasarkan kemampuan produk, bukan hanya jenis file. Contohnya, perilaku pencarian katalog berada bersama komponen dan hook katalog; aturan tampilan peta tetap di `features/map/`. Komponen generik seperti tombol dan keadaan kosong ditempatkan di `components/ui/`.

## 4. Tanggung jawab aplikasi

### Frontend

- Menyediakan halaman publik: beranda, katalog daftar/peta, profil UMKM, formulir pengajuan, serta halaman tentang.
- Menyimpan pencarian, filter wilayah/kategori, halaman hasil, dan mode daftar/peta di URL bila relevan agar hasil dapat dibagikan.
- Mengambil data melalui `services/httpClient.js` dan API feature; tidak menaruh SQL, kredensial database, atau logika otorisasi admin di frontend.
- Menampilkan popover marker saat hover/fokus dan ketukan; pilihan marker serta kartu daftar saling tersinkron.
- Menggunakan konfigurasi `VITE_API_BASE_URL`, `VITE_MAP_TILE_URL`, dan `VITE_MAP_ATTRIBUTION`. Variabel `VITE_*` bukan tempat menyimpan rahasia.

### Backend

- Menyediakan API versi `/api/v1` dan format respons JSON yang konsisten.
- Memisahkan route → controller → service → repository agar aturan moderasi dan query mudah ditinjau.
- Mengembalikan hanya profil yang disetujui dan kolom publik; koordinat/alamat menyesuaikan persetujuan lokasi.
- Meninjau pengajuan/koreksi sebelum menerbitkan, mencatat perubahan admin, serta membatasi rute admin dengan sesi server.
- Memvalidasi semua input, memakai prepared statements, membatasi ukuran upload, dan tidak menyajikan file upload sebagai skrip yang dapat dieksekusi.
- Membaca rahasia dari `backend/.env`; file `.env` aktual tidak boleh disimpan ke Git.

## 5. Rute API awal

Semua endpoint menggunakan prefix `/api/v1`.

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/umkm` | Publik | Daftar dengan `q`, `category`, `region`, `page`, `limit`, dan mode tampilan. Mengembalikan ringkasan dan koordinat publik yang disetujui. |
| `GET` | `/umkm/:slug` | Publik | Detail satu profil UMKM. |
| `GET` | `/categories` | Publik | Kategori aktif. |
| `GET` | `/regions` | Publik | Kecamatan/wilayah yang tersedia sebagai filter. |
| `POST` | `/submissions` | Publik, rate-limited | Pengajuan profil baru untuk antrean admin. |
| `POST` | `/corrections` | Publik, rate-limited | Koreksi atau laporan profil. |
| `POST` | `/admin/session` | Publik, rate-limited | Login admin dan buat sesi server. |
| `DELETE` | `/admin/session` | Admin | Logout dan hapus sesi. |
| `GET` | `/admin/submissions` | Admin | Lihat antrean pengajuan. |
| `PATCH` | `/admin/submissions/:id` | Admin | Tinjau, minta klarifikasi, setujui, atau tolak pengajuan. |
| `PATCH` | `/admin/umkm/:id` | Admin | Ubah profil, status, dan persetujuan publikasi lokasi. |

Frontend memperlakukan koordinat yang tidak tersedia sebagai lokasi tanpa marker. API tidak membuat koordinat dari alamat secara otomatis pada setiap request; proses geocoding dan verifikasi dilakukan sebagai bagian dari penyiapan/pembaruan data.

## 6. Data inti

Tabel awal yang disarankan:

- `umkm`: nama, slug, deskripsi, status publikasi, kategori, wilayah, jam operasional, harga ringkas, dan waktu konfirmasi.
- `categories`: slug, label, urutan, status aktif.
- `products_services`: relasi ke UMKM, nama, deskripsi, dan kisaran harga opsional.
- `contacts`: jenis kanal, nilai, dan apakah pemilik mengizinkan kanal itu tampil publik.
- `locations`: alamat publik, latitude, longitude, tingkat presisi (`exact`/`area`), sumber koordinat, dan pilihan izin publikasi.
- `media`: path, teks alternatif, jenis aset, dan status izin penggunaan.
- `submissions`: payload yang dikirim, status antrean, catatan peninjauan, dan waktu pengajuan.
- `corrections`: profil terkait, usulan perubahan, status, dan catatan peninjauan.
- `admin_users`, `admin_sessions`, dan `audit_logs`: akses admin dan catatan perubahan.

Data lima kandidat pada PRD dimasukkan sebagai seed hanya setelah kelengkapan sumber diperiksa. Dua alamat yang koordinatnya belum terverifikasi tetap dapat memiliki profil, tetapi belum diberi marker presisi.

## 7. Konfigurasi dan operasi lokal

### Frontend `.env.example`

```dotenv
VITE_API_BASE_URL=/api/v1
VITE_MAP_TILE_URL=https://tile.openstreetmap.org/{z}/{x}/{y}.png
VITE_MAP_ATTRIBUTION=© OpenStreetMap contributors
```

### Backend `.env.example`

```dotenv
NODE_ENV=development
PORT=3000
FRONTEND_ORIGIN=http://localhost:5173
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=jelajah_umkm
DB_USER=root
DB_PASSWORD=
SESSION_SECRET=replace-with-a-long-random-secret
UPLOAD_DIR=./storage/uploads
```

Gunakan password database lokal sesuai konfigurasi XAMPP. Untuk deployment, pisahkan akun database berhak akses minimum dan rahasia production; jangan gunakan kredensial development.

## 8. Konvensi proyek

- Frontend memakai komponen fungsi React; nama komponen `PascalCase.jsx`, helper `camelCase.js`.
- Backend memakai JavaScript ESM dan folder/fungsi `camelCase`; `package.json` menetapkan `"type": "module"`.
- Teks UI berbahasa Indonesia; nama kolom database dan endpoint memakai bahasa Inggris yang konsisten.
- Jangan menggabungkan query SQL ke route handler atau komponen React.
- Jangan menaruh nomor pribadi, alamat rumah, koordinat presisi, kata sandi, secret, atau data pengajuan di seed publik.
- Simpan lockfile untuk frontend dan backend agar versi dependensi dapat direproduksi.
- Komponen React Bits disimpan sebagai source lokal, dengan hanya dependency komponen yang dipakai.

## 9. Urutan implementasi

1. Buat `frontend/` React/Vite JavaScript dan `backend/` Express JavaScript; tetapkan proxy `/api` untuk development.
2. Siapkan koneksi MariaDB XAMPP, skema awal, migration, dan seed wilayah/kategori.
3. Implementasikan endpoint katalog dan profil, lalu hubungkan daftar React.
4. Tambahkan peta React Leaflet, konfigurasi tile/atribusi, marker tersetujui, dan perilaku hover/fokus/ketuk.
5. Tambahkan pengajuan, koreksi, login admin, moderasi, dan audit log.
6. Masukkan komponen React Bits terpilih setelah interaksi utama berjalan dan ukur agar animasi tetap ringan.

## 10. Referensi teknis

- [React Quick Start](https://react.dev/learn)
- [Vite — Getting Started](https://vite.dev/guide/)
- [React Router — Installation](https://reactrouter.com/start/declarative/installation)
- [Express — Installing](https://expressjs.com/en/starter/installing/)
- [React Leaflet — Installation](https://react-leaflet.js.org/docs/start-installation/)
- [React Bits — Introduction](https://reactbits.dev/get-started/introduction)
- [React Bits — Animated Content](https://www.reactbits.dev/animations/animated-content)
- [React Bits — Carousel](https://www.reactbits.dev/components/carousel)
- [OpenStreetMap — Tile Usage Policy](https://operations.osmfoundation.org/policies/tiles/)
