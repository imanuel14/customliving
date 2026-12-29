Berikut tahapan implementasi lengkap dari awal sampai peluncuran, mengikuti roadmap 4 minggu di PRD dan desain **Custom Living** terakhir. Kode di pesan sebelumnya adalah inti **Fase 3**, jadi bagian itu cukup Anda rujuk.

## Gambaran tahapan

| Fase | Waktu | Hasil akhir |
|---|---|---|
| 1. Inisiasi | Minggu 1 | PRD final, skema DB disepakati, aset siap |
| 2. Desain UI/UX | Minggu 1–2 | Desain final di Stitch/Figma, copy Indonesia, aset `.webp` |
| 3. Development | Minggu 2–3 | Laravel + MySQL + frontend jalan di lokal/staging |
| 4. Finalisasi | Minggu 4 | Testing, optimasi, deploy, domain aktif |

## Fase 1: Inisiasi (Minggu 1)

**1.1 Finalisasi keputusan (sebelum menulis kode)**
- Tetapkan brand: **Custom Living**, Bahasa Indonesia, Laravel + Blade tanpa API.
- Tetapkan 4 kategori sesuai PRD: Ruang Tamu, Kamar Tidur, Ruang Makan, Custom Made.
- Tetapkan data bisnis: nomor WhatsApp, email, alamat, jam operasional, IG, TikTok.
- Putuskan apakah harga ditampilkan, atau "Hubungi untuk harga" untuk sebagian produk.

**1.2 Lengkapi PRD**
- Tempel tangkapan layar desain ke bagian "SISIPKAN SCREENSHOT STITCH" (hero dan grid katalog).
- Catat 3 revisi PRD yang sudah kita sepakati:
  - `harga` memakai `DECIMAL(12,2)`, bukan `(10,2)`.
  - Kolom `bahan` dan `dimensi` ditambahkan.
  - Form enquiry digantikan WhatsApp.

**1.3 Siapkan lingkungan kerja**
```bash
php -v          # minimal 8.2
composer -V
node -v         # opsional
git --version
```
Buat database kosong `customliving` di MySQL (HeidiSQL/phpMyAdmin/Laragon).

**1.4 Siapkan repository**
```bash
git checkout -b feat/custom-living
```
Pastikan `.gitignore` memuat `.env`, `/vendor`, dan `/node_modules`.

**Kriteria selesai Fase 1:** PRD final, DB kosong siap, branch dibuat.

## Fase 2: Desain UI/UX (Minggu 1–2)

**2.1 Lengkapi bagian desain yang kurang.** Dari analisis, ini belum ada di desain:
- Teks hero dan tombol "Lihat Katalog".
- Tombol "Konsultasi Gratis" di kanan atas header.
- Filter kategori ruangan.
- Harga dan tombol "Tanyakan Detail" di kartu.
- Poin keunggulan ke-4, galeri portofolio, FAQ, dan floating WhatsApp.

Buat layar tambahan di Stitch/Figma untuk semua itu, termasuk versi **mobile** (lebar ±375px).

**2.2 Siapkan aset gambar**
- Hero: 3 foto suasana ruangan (±1600×900).
- Produk: 1 foto per produk (rasio 4:3, ±800×600).
- Portofolio: 3 foto proyek.
- Konversi ke `.webp` (kualitas 75–80) lewat Squoosh atau `cwebp`, dan usahakan tiap gambar **di bawah ±150 KB**.
- Penamaan: `images/hero/hero-1.webp`, `images/produk/101.webp` (nama = ID produk), `images/portofolio/villa.webp`.

**2.3 Siapkan copy Bahasa Indonesia.** Tulis atau periksa headline hero (3 slide), 4 poin keunggulan, FAQ, deskripsi portofolio, dan pesan WhatsApp default.

**2.4 Siapkan data produk dalam spreadsheet** dengan kolom: ID, kategori, nama, bahan, dimensi, harga, status (`ready`/`preorder`), nama file gambar. Ini sumber data seeder dan bahan review pemilik bisnis.

**Kriteria selesai Fase 2:** desain desktop dan mobile disetujui, semua aset `.webp` dan copy siap.

## Fase 3: Development (Minggu 2–3)

Kerjakan berurutan. Tiap langkah di-commit terpisah agar mudah ditinjau.

**3.1 Fondasi proyek**
- Salin `.env.example` ke `.env`, lalu isi DB (`DB_DATABASE=customliving`), `APP_NAME`, `APP_LOCALE=id`, `CL_WHATSAPP`, `CL_EMAIL`.
```bash
composer install
php artisan key:generate
```
- Hapus file CONCREA lama dan buat `config/customliving.php` (*Langkah 1–3 pesan sebelumnya*).
- Commit: `chore: bersihkan file lama dan tambah config`.

**3.2 Database**
- Buat 3 migrasi: `kategori`, `produk_furniture`, `portofolio`, lalu jalankan `php artisan migrate`.
- Periksa di MySQL bahwa index ada:
```sql
SHOW INDEX FROM produk_furniture;
```
Harus muncul index `(id_kategori, status)` dan `status`.
- Commit: `feat(db): skema kategori, produk_furniture, portofolio`.

**3.3 Model dan data awal**
- Buat model `Kategori`, `Produk`, `Portofolio`, dan seeder dari spreadsheet Fase 2.4.
```bash
php artisan db:seed --class=CustomLivingSeeder
```
- Uji cepat di Tinker:
```bash
php artisan tinker
>>> App\Models\Produk::with('kategori')->count()
```
- Commit: `feat(model): model dan seeder`.

**3.4 Controller, route, layout**
- Buat `HomeController`, route `/`, `layouts/app.blade.php` (`lang="id"`, font, meta SEO), dan `home.blade.php`.
- Commit: `feat: halaman beranda dan layout`.

**3.5 Komponen tampilan berurutan sesuai PRD**

Kerjakan satu per satu, lalu cek di browser sebelum lanjut:

| Urutan | Bagian PRD | Partial |
|---|---|---|
| 1 | A. Header dan navigasi + CTA Konsultasi Gratis | `announcement`, `header` |
| 2 | B. Hero + "Lihat Katalog" | `hero` |
| 3 | C. Katalog + filter + badge + WhatsApp | `catalog`, `product-card` |
| 4 | D. Keunggulan dan Portofolio | `keunggulan`, `portofolio` |
| 5 | FAQ | `faq` |
| 6 | E. Footer + floating WhatsApp | `kontak`, `footer`, `whatsapp-float` |

Setelah itu pasang `customliving.css` dan `customliving.js`. Commit tiap komponen, misalnya `feat(ui): hero slider`.

**3.6 Pengisian data tanpa koding (tujuan PRD #3).** Pilih satu:
- **Sementara:** tim mengedit lewat phpMyAdmin atau HeidiSQL, cukup mengubah baris di `produk_furniture`.
- **Lebih baik:** pasang panel admin seperti **Filament** untuk CRUD produk dan unggah gambar. Ini langkah lanjutan setelah halaman publik stabil, jadi kerjakan di branch terpisah dan ikuti dokumentasi versi terbaru.

**Kriteria selesai Fase 3:** seluruh bagian PRD A–E tampil dari DB, filter dan WhatsApp berfungsi, layout rapi di desktop dan mobile.

## Fase 4: Finalisasi dan peluncuran (Minggu 4)

**4.1 Testing fungsional**

| Uji | Hasil yang diharapkan |
|---|---|
| Klik tiap chip kategori | Jumlah produk sesuai, URL `?kategori=...` berubah |
| "Tanyakan Detail" | WhatsApp terbuka dengan nama dan ID produk |
| "Lihat Katalog", menu, logo | Scroll tepat ke section, logo kembali ke atas |
| Floating WhatsApp | Terlihat terus saat scroll |
| Badge Ready/Pre-Order | Sesuai kolom `status` |
| Produk tanpa harga | Menampilkan "Hubungi untuk harga" |
| Kategori kosong | Pesan "Belum ada produk" muncul |

Uji di Chrome, Safari/iOS, dan Android, minimal layar 375px, 768px, dan 1280px.

**4.2 Uji database (PRD non-fungsional)**
- Kecepatan: jalankan `EXPLAIN SELECT ... FROM produk_furniture WHERE id_kategori = 1 AND status = 'ready';` dan pastikan memakai index.
- Keamanan: Eloquent memakai prepared statement. Jangan pernah menulis `DB::raw` dengan input pengunjung.
- Tambahkan sekitar 50–100 produk dummy lewat seeder atau factory, lalu pastikan halaman tetap cepat.

**4.3 Uji performa**
- Chrome DevTools → Lighthouse (mode Mobile). Target PRD: **memuat < 2,5 detik di mobile**.
- Jika lambat: kecilkan gambar, pastikan semua kecuali hero slide pertama memakai `loading="lazy"`, dan cek ukuran gambar hero.

**4.4 Uji aksesibilitas dan SEO dasar**
- Navigasi hanya dengan keyboard (Tab, Enter, Esc di menu).
- Semua gambar punya `alt`, judul dan deskripsi halaman terisi.
- Lighthouse Accessibility dan SEO ≥ 90.

**4.5 Review dan perbaikan**
- Buka Pull Request `feat/custom-living` → `main`.
- Pemilik bisnis memeriksa teks, harga, foto, dan nomor WhatsApp, lalu revisi dikerjakan di branch yang sama.

**4.6 Deploy**
1. Siapkan hosting yang mendukung PHP 8.2+ dan MySQL, lalu arahkan domain ke folder `public/`.
2. Di server:
```bash
git clone <repo> && cd <repo>
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate
```
3. Isi `.env` produksi: `APP_ENV=production`, **`APP_DEBUG=false`**, `APP_URL=https://domain-anda`, kredensial DB produksi.
4. Jalankan:
```bash
php artisan migrate --force
php artisan db:seed --class=CustomLivingSeeder   # hanya sekali, jika data awal diperlukan
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
5. Unggah folder `public/images/`, aktifkan HTTPS, dan cek ulang di domain asli.

> Jangan pakai `migrate:fresh` di produksi, karena akan menghapus semua data.

**4.7 Setelah rilis**
- Pasang Google Analytics atau Search Console (opsional), lalu kirim sitemap.
- Siapkan backup database berkala.
- Catat cara tim menambah produk (SOP singkat).

**Kriteria selesai Fase 4:** semua tabel uji lolos, Lighthouse mobile memenuhi target, situs hidup di domain resmi.

## Ringkasan pemetaan ke PRD

| Tujuan PRD | Terpenuhi lewat |
|---|---|
| Tampilan premium dan konversi | Desain Fase 2, hero + CTA + floating WhatsApp |
| Katalog dinamis dari MySQL | Migrasi, model, seeder, partial katalog |
| Update produk tanpa koding | Langkah 3.6 (phpMyAdmin sementara, Filament lanjutan) |
| Query < 1 detik | Index `(id_kategori, status)`, dicek di 4.2 |
| SQL injection aman | Eloquent / prepared statement |
| Mobile < 2,5 detik | Gambar `.webp`, lazy loading, dicek di 4.3 |

Mau saya detailkan salah satu bagian, misalnya langkah pasang Filament untuk panel admin produk, atau panduan konversi gambar ke `.webp` secara massal?