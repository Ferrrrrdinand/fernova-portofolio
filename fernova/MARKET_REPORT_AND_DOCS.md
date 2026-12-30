# Laporan Riset Pasar & Dokumentasi Teknis — FERNOVA STORE

Dokumen ini merangkum hasil riset pasar produk digital (template website & modul PHP) di Indonesia, daftar target pembeli, referensi marketplace/desain, serta dokumentasi teknis sistem **FERNOVA STORE** yang telah dibangun di folder `fernova/`.

---

## 1. Ringkasan Eksekutif

**FERNOVA** (*Ideas • Craft • Evolve*) memiliki lini layanan yang selaras dengan kebutuhan pasar produk digital Indonesia, khususnya **Website Development**, **Digital Modules**, **Digital Products**, **Event Organizer**, dan **Top Up & Game Service**.

Model toko ala Shopee untuk produk digital menggantikan pengiriman kurir fisik dengan **akses unduhan otomatis (*instant digital delivery*)** dan kode lisensi setelah pembayaran terverifikasi.

---

## 2. Kategori Produk Unggul di Pasar Indonesia

Berdasarkan riset marketplace source code lokal (*MyCoding*, *Sharecode.id*, *Tokopedia/Shopee*, dan *Mayar*), berikut kategori produk digital yang paling diminati beserta kisaran harga pasarnya:

| Peringkat | Kategori Web / Tools | Kisaran Harga Pasar | Target Utama |
| :---: | :--- | :--- | :--- |
| **1** | **Web Top-Up Game & PPOB** *(integrasi API Digiflazz / VIP Reseller)* | Rp 150.000 – Rp 1.650.000 | Reseller game, konter pulsa digital |
| **2** | **Platform Undangan Digital** *(Multi-user, RSVP, Amplop Digital, QR Check-in)* | Rp 75.000 – Rp 500.000 | Wedding Organizer, EO, freelancer |
| **3** | **Otomasi WhatsApp & Marketing** *(WA Gateway / Blast / Notifikasi Order)* | Rp 399.000 – Rp 1.000.000 | Pemilik toko online, UMKM, agensi |
| **4** | **Toko Produk Digital & SaaS Lokal** *(Auto-download, lisensi, QRIS/VA)* | Rp 199.000 – Rp 2.000.000+ | Kreator digital, penjual e-book/script |
| **5** | **POS / Kasir Mini & Booking Jasa** *(F&B, Barbershop, Laundry, Klinik)* | Rp 150.000 – Rp 500.000 | UMKM toko fisik & usaha jasa |
| **6** | **PPDB Sekolah & SPK/Akademis** *(Pendaftaran siswa, CBT, metode AHP/SAW)* | Rp 99.000 – Rp 350.000 | Sekolah, lembaga kursus, mahasiswa |

### Segmen Harga Psikologis Pasar
- **Kelas Pemula / Mahasiswa (Rp 50.000 – Rp 150.000):** Modul terpisah, landing page UMKM, starter kit, referensi tugas akhir.
- **Kelas UMKM / Bisnis Menengah (Rp 150.000 – Rp 500.000):** Undangan digital, booking jasa, kasir/POS mini, PPDB sekolah, company profile.
- **Kelas Enterprise / Otomasi Komersial (Rp 500.000 – Rp 2.000.000+):** Web Top-Up Game/PPOB otomatis, platform SaaS multi-user, WA Blast, bundling + jasa instalasi.

---

## 3. Pemetaan 12 Segmen Target Pembeli di Indonesia

| No | Segmen Target | Produk / Modul yang Dicari | Kisaran Harga |
| :---: | :--- | :--- | :--- |
| 1 | **Freelancer & Agensi Web Lokal** | Starter kit Company Profile, Modul Auth/Role, Payment Gateway (Midtrans/Tripay), Cek Ongkir RajaOngkir, WA Notif | Rp 75rb – Rp 350rb |
| 2 | **Reseller Game & Konter Pulsa** | Web Top-Up Game & PPOB otomatis (API Digiflazz/VIP Reseller) | Rp 250rb – Rp 1,5jt |
| 3 | **Wedding & Event Organizer (WO/EO)** | Platform undangan digital multi-klien (RSVP + amplop digital), tiket event & QR Check-in | Rp 150rb – Rp 600rb |
| 4 | **UMKM Kuliner, Cafe & Catering** | Web menu QR di meja, keranjang order via WhatsApp, kasir/POS mini + struk thermal | Rp 100rb – Rp 400rb |
| 5 | **Barbershop, Salon, Laundry & Klinik** | Web booking jadwal anti-bentrok, antrean real-time, pengingat jadwal via WA | Rp 150rb – Rp 450rb |
| 6 | **Sekolah, Bimbel, Kursus & Pesantren** | Sistem PPDB online, ujian CBT berbasis web, portal e-learning, tagihan SPP | Rp 150rb – Rp 500rb |
| 7 | **Konten Kreator & Komunitas Esports** | Bio-link custom, toko aset digital, portal turnamen & bracket esports | Rp 75rb – Rp 300rb |
| 8 | **Owner Kos, Properti & Rental** | Katalog kamar/properti, kalender ketersediaan tanggal, kalkulator sewa | Rp 150rb – Rp 450rb |
| 9 | **Seller Fashion, Skincare & Marketplace** | Landing page konversi tinggi, katalog varian ukuran/warna, sistem voucher | Rp 100rb – Rp 350rb |
| 10 | **Travel, Tour Operator & Sewa Mobil** | Booking paket wisata/kendaraan, jadwal keberangkatan, invoice PDF | Rp 200rb – Rp 500rb |
| 11 | **Mahasiswa IT & Pembelajar Coding** | Source code bersih (PHP Native / Laravel), sistem SPK (AHP/SAW), dashboard admin | Rp 50rb – Rp 150rb |
| 12 | **Pengurus Komunitas, Koperasi & RT/RW** | Portal informasi warga/anggota, pencatatan kas/iuran transparan | Rp 99rb – Rp 250rb |

---

## 4. Daftar Referensi Marketplace & Desain

### A. Marketplace Source Code & Produk Digital Indonesia
- **MyCoding (`mycoding.id`)** — Referensi produk PHP/Laravel (Top-Up Game, Undangan Digital, WA Blast, Kasir/POS).
- **Belisc (`belisc.com`)** — Marketplace source code PHP (Laravel, CodeIgniter), template web, dan dashboard admin.
- **Sharecode (`sharecode.id`) & BeliScript** — Komunitas & marketplace developer lokal (Rp 50rb – Rp 500rb).
- **Kasep Code (`kasepcode.com`) & Raja Coding (`rajacoding.com`)** — Referensi niche sistem sekolah (PPDB), absensi, klinik/apotek, dan instansi.
- **StokCoding (`stokcoding.com`) & Anindyadev (`anindyadev.com`)** — Referensi segmen akademis (SPK, sistem pakar, CRUD PHP).
- **Mayar (`mayar.id`)** — Referensi infrastruktur checkout digital lokal (QRIS/VA & pengiriman file otomatis).

### B. Referensi Template & UI Kit Open-Source
- **HTML5 UP (`html5up.net`)** — Template HTML/CSS ringan (*Solid State*, *Photon*, *Helios*, *Dimension*).
- **Preline UI (`preline.co`) & FlyonUI (`flyonui.com`)** — Komponen UI & dashboard gratis berbasis Tailwind CSS.
- **Kata kunci riset GitHub:** `free saas landing page tailwind template`, `digital product landing page template github`, `php point of sale open source`.

---

## 5. Dokumentasi Teknis Sistem FERNOVA STORE

### A. Struktur Folder `fernova/`
```text
fernova/
├── index.php                  # Etalase utama (Shopee-style Storefront, Search, Cart, Orders)
├── brand.css                  # Stylesheet resmi Fernova (Midnight Blue, Nova Blue, Soft Orange)
├── store.js                   # Logika filter, search, modal produk, keranjang, dan checkout
├── download.php               # Handler unduhan paket & license key untuk order PAID_UNLOCKED
├── MARKET_REPORT_AND_DOCS.md  # Laporan riset pasar & dokumentasi teknis ini
├── api/
│   └── store_api.php          # Endpoint PHP (Session Cart, Voucher, Checkout, Verify Payment)
├── data/
│   └── store.php              # Katalog produk ($storeProducts), kategori, dan voucher
├── storage/
│   └── orders.json            # Penyimpanan riwayat order JSON
└── catalog_items/             # Folder khusus terpisah untuk seluruh file template & modul
    ├── templates/             # Taruh paket .zip template website di sini
    └── modules/               # Taruh paket .zip modul PHP di sini
```

### B. Alur Kerja Transaksi
1. **Storefront (`fernova/index.php`):** Menampilkan katalog dari `fernova/data/store.php` dengan pencarian langsung, filter kategori, pengurutan harga/rating, dan countdown Flash Sale.
2. **Keranjang & Voucher (`fernova/api/store_api.php`):** Keranjang disimpan di `$_SESSION['fn_cart']`. Voucher bawaan yang tersedia:
   - `FERNOVA10` (Diskon 10%)
   - `CYBER25` (Potongan Rp 25.000)
3. **Checkout & Status Pembayaran:**
   - Metode `QRIS Instant` langsung berstatus `PAID_UNLOCKED` (simulasi auto-unlock).
   - Metode `Bank Transfer` / `E-Wallet` berstatus `AWAITING_VERIFY` dan dapat diverifikasi melalui tombol `[ ADMIN_VERIFY_PAYMENT ]` di modal **Orders**.
   - Semua pesanan dicatat ke `fernova/storage/orders.json`.
4. **Pengiriman Digital (`fernova/download.php`):** Memvalidasi `order_id` dan `product_id` pada order berstatus `PAID_UNLOCKED`, lalu menghasilkan file unduhan beserta *License Key* unik (`FN-LIC-...`).

### C. Cara Menjalankan Server Lokal (PHP 8.2)
Jalankan perintah berikut dari folder root `f:\Save VS Code\PORTOFOLIO`:
```powershell
& 'C:\xampp\php\php.exe' -S localhost:8080
```
Lalu buka:
- Portofolio Utama: `http://localhost:8080/`
- Fernova Store: `http://localhost:8080/fernova/`

### D. Cara Menambah Produk Baru
1. Taruh file paket `.zip` Anda ke `fernova/catalog_items/templates/` atau `fernova/catalog_items/modules/`.
2. Tambahkan entri array baru ke `$storeProducts` di `fernova/data/store.php` (isi `id`, `title`, `category`, `price`, `original_price`, `rating`, `sold`, `version`, `tags`, `desc`, dan `features`).
3. Simpan file dan refresh `http://localhost:8080/fernova/`.
