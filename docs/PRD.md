# PRODUCT REQUIREMENTS DOCUMENT (PRD)

# ANGGITO POS

**Sistem Point of Sale UMKM Street Coffee Tambak Boyo**

| Informasi | Keterangan |
|---|---|
| Nama Produk | Anggito POS |
| Jenis Produk | Web-Based Point of Sale |
| Pengguna | Admin/Pemilik dan Kasir |
| Organisasi | UMKM Street Coffee Tambak Boyo |
| Versi Dokumen | 1.0 – Draft |
| Status | Draft untuk Review |

---

## 1. Product Overview

### 1.1 Deskripsi Produk

Anggito POS merupakan aplikasi Point of Sale berbasis web yang dirancang untuk membantu kegiatan operasional UMKM Street Coffee Tambak Boyo. Sistem ini bertujuan menggantikan pencatatan transaksi secara manual menjadi sistem digital yang terpusat.

Sistem menyediakan pengelolaan transaksi penjualan, data menu, bahan baku, resep, serta laporan dan keuangan. Dengan adanya sistem ini, proses pencatatan penjualan dan pemantauan persediaan dapat dilakukan secara lebih terstruktur dan terintegrasi.

### 1.2 Tujuan Produk

1. Mempermudah proses transaksi penjualan.
2. Mengelola data menu dan harga produk.
3. Memantau persediaan bahan baku secara terstruktur.
4. Menghubungkan resep menu dengan kebutuhan bahan baku.
5. Membantu pemilik memantau penjualan dan kondisi keuangan.
6. Mengurangi kesalahan pencatatan transaksi dan stok.

### 1.3 Target Pengguna

- **Admin/Pemilik:** Mengelola data sistem, memantau operasional, dan melihat laporan.
- **Kasir:** Melayani pelanggan, memasukkan pesanan, dan memproses pembayaran.

---

## 2. Product Scope

### 2.1 Modul Utama

Anggito POS memiliki lima modul utama:

| No. | Modul | Deskripsi |
|---|---|---|
| 1 | Autentikasi Sistem | Mengelola proses login dan hak akses pengguna. |
| 2 | Mengelola Transaksi Penjualan | Memproses pesanan, validasi stok, dan pembayaran. |
| 3 | Mengelola Data Menu | Mengelola informasi dan ketersediaan menu. |
| 4 | Mengelola Data Bahan Baku & Resep | Mengelola persediaan bahan baku dan komposisi resep. |
| 5 | Mengelola Laporan & Keuangan | Mengelola tutup kasir, pengeluaran, dashboard, dan laporan keuangan. |

### 2.2 Batasan Sistem

Sistem berfokus pada operasional penjualan dan pengelolaan persediaan UMKM Street Coffee Tambak Boyo.

Fitur yang termasuk dalam cakupan:

- Login pengguna berdasarkan role.
- Transaksi penjualan dan pembayaran Tunai/QRIS.
- Pengelolaan data menu.
- Pengelolaan bahan baku dan resep.
- Pemantauan stok minimum.
- Tutup kasir dan laporan keuangan.
- Dashboard ringkasan penjualan.

Fitur di luar cakupan yang dijelaskan dalam SRS tidak ditambahkan ke prototype tanpa persetujuan.

### 2.3 Prioritas Pengembangan

SRS menetapkan transaksi penjualan dan manajemen stok sebagai fokus MVP awal. Dashboard dan model keuangan dikembangkan pada sprint lanjutan.

Untuk kebutuhan prototype, seluruh lima modul tetap ditampilkan agar keseluruhan sistem dapat dievaluasi. Prioritas implementasi tetap dapat dibagi menjadi beberapa tahap.

---

## 3. User & Role Management

### 3.1 Admin/Pemilik

Admin/Pemilik memiliki tanggung jawab mengelola sistem dan memantau operasional usaha.

Hak akses:

- Login dan logout.
- Melihat dashboard.
- Mengelola transaksi penjualan.
- Mengelola data menu.
- Mengelola data bahan baku.
- Mengelola resep menu.
- Melihat laporan penjualan dan keuangan.
- Melakukan tutup kasir.
- Mencatat pengeluaran operasional.

**Ketentuan prototype:** Admin juga dapat menjalankan fungsi Kasir. Ketika Admin membuka halaman Transaksi, tampilan dan fungsi transaksi harus sama dengan halaman Transaksi milik Kasir.

### 3.2 Kasir

Kasir bertanggung jawab melayani pelanggan dan memproses transaksi penjualan.

Hak akses:

- Login dan logout.
- Membuka halaman Transaksi Penjualan.
- Memilih menu dan memasukkan pesanan.
- Menambahkan catatan pesanan.
- Memproses pembayaran Tunai atau QRIS.
- Melihat struk digital setelah transaksi berhasil.

Kasir tidak memiliki akses ke pengelolaan data menu, bahan baku, resep, maupun laporan keuangan.

---

## 4. Functional Requirements

### 4.1 Modul Autentikasi Sistem (Login)

**Tujuan:** Memastikan pengguna dapat masuk ke sistem sesuai dengan hak aksesnya.

**Aktor:** Admin/Pemilik dan Kasir.

**Kebutuhan fungsional:**

- Sistem menyediakan satu halaman login.
- Pengguna memasukkan username dan password.
- Pengguna memilih atau menggunakan role yang sesuai dengan akunnya.
- Sistem memvalidasi username, password, dan role.
- Sistem mengarahkan pengguna ke halaman sesuai hak akses.
- Pengguna dapat keluar dari sistem melalui fitur logout.
- Halaman selain login hanya dapat diakses setelah autentikasi berhasil.

**Alur utama:**

1. Pengguna membuka halaman login.
2. Sistem menampilkan form login.
3. Pengguna memasukkan username dan password.
4. Pengguna mengirim data login.
5. Sistem memeriksa kecocokan akun.
6. Jika valid, sistem mengarahkan pengguna ke halaman sesuai role.
7. Jika tidak valid, sistem menampilkan pesan kesalahan.

**Kondisi alternatif:**

- Username atau password salah: tampilkan pesan "Username atau password salah".
- Tiga kali gagal login berturut-turut: akun diblokir sementara selama lima menit.
- Pengguna belum login tetapi membuka halaman internal: sistem mengarahkan kembali ke halaman login.

**Hasil akhir:** Pengguna berhasil masuk ke sistem sesuai hak akses.

### 4.2 Modul Mengelola Transaksi Penjualan

**Tujuan:** Memproses pesanan pelanggan sampai pembayaran selesai dan transaksi tersimpan.

**Aktor:** Kasir dan Admin/Pemilik.

**Kebutuhan fungsional:**

- Sistem menampilkan daftar menu yang tersedia.
- Sistem menyediakan kategori menu.
- Pengguna dapat memilih menu.
- Pengguna dapat mengatur jumlah pesanan.
- Pengguna dapat menambahkan catatan pada pesanan.
- Sistem menghitung total harga secara otomatis.
- Sistem melakukan validasi ketersediaan bahan baku.
- Sistem menampilkan status menu habis jika stok tidak mencukupi.
- Sistem menyediakan metode pembayaran Tunai dan QRIS.
- Sistem menyimpan transaksi setelah pembayaran berhasil.
- Sistem mengurangi stok bahan baku berdasarkan resep secara otomatis.
- Sistem menampilkan struk digital setelah transaksi berhasil.

**Alur utama pemesanan:**

1. Kasir membuka halaman Transaksi.
2. Sistem menampilkan daftar menu dan keranjang pesanan.
3. Kasir memilih kategori menu.
4. Kasir memilih produk yang dipesan.
5. Sistem memvalidasi ketersediaan stok bahan baku.
6. Jika stok tersedia, produk dimasukkan ke keranjang.
7. Kasir mengatur jumlah pesanan dan menambahkan catatan jika diperlukan.
8. Sistem menghitung total harga.
9. Kasir melanjutkan ke pembayaran.
10. Sistem menampilkan ringkasan pesanan.
11. Kasir memilih metode pembayaran.
12. Sistem memproses pembayaran.
13. Sistem menyimpan transaksi dan mengurangi stok bahan baku.
14. Sistem menampilkan struk digital.

**Validasi stok:**

- Sistem memeriksa stok bahan baku berdasarkan resep setiap menu.
- Jika bahan baku tidak mencukupi, sistem menolak penambahan menu ke pesanan.
- Menu yang tidak dapat dijual ditampilkan dengan status "Habis".
- Sistem menampilkan pesan "Stok [Nama Bahan] tidak mencukupi".

**Pembayaran Tunai:**

1. Kasir memilih metode pembayaran Tunai.
2. Sistem menampilkan input nominal uang yang diterima.
3. Kasir memasukkan nominal pembayaran.
4. Sistem menghitung kembalian secara otomatis.
5. Jika uang pas, sistem menampilkan informasi bahwa tidak ada kembalian.
6. Jika uang lebih, sistem menampilkan nominal kembalian.
7. Jika uang kurang, sistem menampilkan kekurangan pembayaran.
8. Jika kembalian tidak tersedia, kasir dapat menawarkan QRIS atau uang pas.
9. Setelah pembayaran dikonfirmasi, sistem menyimpan transaksi dan menampilkan struk digital.

**Pembayaran QRIS:**

1. Kasir memilih metode pembayaran QRIS.
2. Sistem menampilkan informasi untuk melakukan scan QRIS yang tersedia di meja.
3. Pelanggan melakukan pembayaran melalui QRIS.
4. Kasir memeriksa notifikasi pembayaran masuk.
5. Kasir menekan tombol konfirmasi pembayaran diterima.
6. Sistem menyimpan transaksi.
7. Sistem mengurangi stok bahan baku.
8. Sistem menampilkan struk digital.

**Kondisi alternatif:**

- Stok tidak mencukupi: menu tidak dapat ditambahkan.
- Nominal Tunai kurang: sistem meminta kasir memasukkan nominal yang sesuai.
- Kembalian tidak tersedia: pembayaran dapat dialihkan ke QRIS atau uang pas.
- Pembayaran QRIS gagal atau dibatalkan: kasir dapat kembali ke halaman pesanan.

**Hasil akhir:** Transaksi tersimpan, stok diperbarui, dan struk digital ditampilkan.

### 4.3 Modul Mengelola Data Menu

**Tujuan:** Mengelola informasi menu yang tersedia untuk dijual.

**Aktor:** Admin/Pemilik.

**Kebutuhan fungsional:**

- Sistem menampilkan daftar menu.
- Admin dapat menambahkan menu.
- Admin dapat melihat detail menu.
- Admin dapat mengubah data menu.
- Admin dapat menghapus menu sesuai ketentuan.
- Admin dapat mengatur status ketersediaan menu.
- Perubahan data menu langsung terlihat pada halaman POS Kasir.

**Data menu:**

- Nama menu.
- Kategori.
- Harga.
- Gambar.
- Status ketersediaan.

**Alur tambah menu:**

1. Admin membuka halaman Kelola Data Menu.
2. Sistem menampilkan daftar menu.
3. Admin menekan tombol Tambah Menu.
4. Sistem menampilkan formulir input.
5. Admin mengisi informasi menu.
6. Sistem memvalidasi data.
7. Admin menekan tombol Simpan.
8. Sistem menyimpan data.
9. Sistem menampilkan notifikasi "Menu berhasil ditambahkan".

**Alur edit menu:**

1. Admin memilih menu yang ingin diubah.
2. Sistem menampilkan formulir dengan data sebelumnya.
3. Admin mengubah informasi menu.
4. Sistem memvalidasi perubahan.
5. Admin menyimpan perubahan.
6. Sistem memperbarui data menu.
7. Sistem menampilkan notifikasi "Menu berhasil diupdate".

**Alur hapus menu:**

1. Admin memilih menu.
2. Admin menekan tombol Hapus.
3. Sistem menampilkan dialog konfirmasi.
4. Jika disetujui, sistem memproses penghapusan sesuai ketentuan riwayat transaksi.
5. Sistem menampilkan notifikasi hasil penghapusan.

**Kondisi alternatif:**

- Harga tidak valid atau negatif: tampilkan pesan "Harga harus berupa angka positif".
- Admin membatalkan penghapusan: sistem kembali ke daftar menu.
- Menu sudah memiliki riwayat transaksi: menu tidak boleh dihapus permanen dan harus diubah menjadi status Hidden.

**Hasil akhir:** Data menu tersimpan dan perubahan dapat dilihat pada halaman transaksi.

### 4.4 Modul Mengelola Data Bahan Baku & Resep

**Tujuan:** Mengelola persediaan bahan baku dan menghubungkannya dengan komposisi resep setiap menu.

**Aktor:** Admin/Pemilik.

**Kebutuhan fungsional bahan baku:**

- Sistem menampilkan daftar bahan baku.
- Admin dapat menambahkan bahan baku.
- Admin dapat melihat detail bahan baku.
- Admin dapat mengubah data bahan baku.
- Admin dapat menghapus bahan baku sesuai ketentuan.
- Sistem memantau jumlah stok.
- Sistem memberikan peringatan ketika stok mencapai atau berada di bawah batas minimum.

**Data bahan baku:**

- Nama bahan baku.
- Satuan.
- Stok awal.
- Stok minimum.
- Harga beli.

**Alur tambah/edit bahan baku:**

1. Admin membuka halaman Bahan Baku & Resep.
2. Sistem menampilkan daftar bahan baku.
3. Admin memilih Tambah Bahan Baku atau Edit.
4. Sistem menampilkan formulir.
5. Admin memasukkan atau mengubah data.
6. Sistem memvalidasi data.
7. Admin menekan Simpan.
8. Sistem menyimpan perubahan.
9. Sistem memeriksa kondisi stok terhadap stok minimum.
10. Sistem menampilkan notifikasi keberhasilan atau peringatan stok menipis.

**Kebutuhan fungsional resep:**

- Sistem menampilkan daftar menu yang belum memiliki resep.
- Admin dapat memilih menu untuk dibuatkan resep.
- Admin dapat memilih bahan baku dari daftar yang tersedia.
- Admin dapat menentukan takaran setiap bahan baku.
- Admin dapat menyimpan resep.
- Sistem memvalidasi takaran dan ketersediaan bahan baku.

**Alur pemetaan resep:**

1. Admin membuka fitur Mapping Resep.
2. Sistem menampilkan daftar menu yang belum memiliki resep.
3. Admin memilih salah satu menu.
4. Sistem menampilkan formulir resep.
5. Admin memilih bahan baku.
6. Admin memasukkan takaran bahan baku.
7. Admin menyimpan resep.
8. Sistem memvalidasi data.
9. Sistem menyimpan hubungan antara menu dan bahan baku.
10. Sistem menampilkan notifikasi "Resep berhasil disimpan".

**Kondisi alternatif:**

- Stok negatif atau tidak valid: tampilkan pesan "Stok harus berupa angka positif".
- Takaran nol atau negatif: tampilkan pesan "Takaran harus berupa angka positif".
- Bahan baku tidak tersedia: tampilkan pesan "Bahan baku tidak ditemukan".
- Bahan baku masih digunakan pada resep: sistem menolak penghapusan dan meminta admin menghapus atau memperbarui resep terlebih dahulu.
- Stok mencapai batas minimum: sistem menampilkan peringatan "Stok [Nama Bahan] menipis, segera belanja!".

**Hasil akhir:** Data bahan baku dan resep tersimpan serta dapat digunakan dalam validasi dan pengurangan stok transaksi.

### 4.5 Modul Mengelola Laporan & Keuangan

**Tujuan:** Membantu pemilik memantau hasil penjualan, melakukan tutup kasir, dan mengevaluasi kondisi keuangan usaha.

**Aktor:** Admin/Pemilik.

**Kebutuhan fungsional dashboard:**

- Sistem menampilkan ringkasan pendapatan hari ini.
- Sistem menampilkan jumlah transaksi.
- Sistem menampilkan menu terlaris.
- Sistem menampilkan informasi penjualan berdasarkan periode.
- Sistem menampilkan data yang berasal dari transaksi tersimpan.

**Kebutuhan fungsional tutup kasir:**

- Admin dapat melakukan proses tutup kasir harian.
- Sistem menghitung total kas berdasarkan transaksi.
- Admin memasukkan jumlah uang fisik yang tersedia.
- Sistem menghitung selisih antara kas yang seharusnya dan kas aktual.
- Sistem mencatat selisih kas.
- Selisih lebih dari 10% memunculkan peringatan dan membutuhkan catatan penjelasan.

**Alur tutup kasir:**

1. Admin membuka fitur Tutup Kasir.
2. Sistem menampilkan ringkasan transaksi dan kas yang seharusnya tersedia.
3. Admin menghitung dan memasukkan jumlah uang fisik.
4. Sistem menghitung selisih kas.
5. Jika terdapat selisih, sistem menampilkan informasi selisih.
6. Jika selisih lebih dari 10%, sistem menampilkan peringatan merah dan meminta catatan penjelasan.
7. Admin mengonfirmasi tutup kasir.
8. Sistem menyimpan data tutup kasir.

**Kebutuhan fungsional pengeluaran operasional:**

- Admin dapat mencatat pengeluaran operasional.
- Data pengeluaran digunakan dalam perhitungan laba rugi.
- Sistem menyimpan informasi pengeluaran.

**Kebutuhan fungsional laporan keuangan:**

- Sistem menyediakan laporan laba rugi.
- Sistem menghitung pendapatan, harga pokok penjualan (HPP), dan pengeluaran operasional.
- Sistem menyediakan pilihan periode harian, mingguan, dan bulanan.
- Admin dapat mengekspor laporan ke format PDF.
- Jika tidak ada transaksi, sistem menampilkan pesan "Belum ada data transaksi untuk periode ini".

**Rumus dasar laba rugi:**

```
Laba/Rugi = Pendapatan - HPP - Pengeluaran Operasional
```

**Hasil akhir:** Admin dapat melihat ringkasan operasional dan laporan keuangan berdasarkan periode yang dipilih.

---

## 5. User Flow

Bagian ini merangkum perjalanan pengguna dari login sampai menyelesaikan aktivitasnya. Detail kebutuhan dan kondisi alternatif setiap fitur dijelaskan pada bagian Functional Requirements.

### 5.1 User Flow Admin/Pemilik

1. Admin membuka halaman Login.
2. Admin memasukkan username dan password.
3. Sistem memvalidasi akun.
4. Admin diarahkan ke Dashboard Admin.
5. Admin memilih modul yang ingin digunakan:
   - Ringkasan/Dashboard.
   - Transaksi.
   - Kelola Data Menu.
   - Bahan Baku & Resep.
   - Laporan & Keuangan.
6. Admin melakukan aktivitas pada modul yang dipilih.
7. Admin dapat berpindah ke modul lain melalui navigasi.
8. Admin melakukan logout ketika selesai.

### 5.2 User Flow Kasir

1. Kasir membuka halaman Login.
2. Kasir memasukkan username dan password.
3. Sistem memvalidasi akun.
4. Kasir diarahkan ke halaman Transaksi.
5. Kasir memilih menu.
6. Sistem melakukan validasi stok.
7. Kasir mengatur pesanan dan catatan.
8. Kasir melanjutkan ke pembayaran.
9. Kasir memilih Tunai atau QRIS.
10. Sistem memproses pembayaran.
11. Sistem menyimpan transaksi dan memperbarui stok.
12. Sistem menampilkan struk digital.
13. Kasir dapat memulai transaksi berikutnya atau logout.

### 5.3 Navigasi Berdasarkan Role

| Halaman/Modul | Admin | Kasir |
|---|---|---|
| Login | Ya | Ya |
| Dashboard | Ya | Tidak |
| Transaksi | Ya | Ya |
| Kelola Data Menu | Ya | Tidak |
| Bahan Baku & Resep | Ya | Tidak |
| Laporan & Keuangan | Ya | Tidak |

---

## 6. Business Rules

Aturan bisnis yang harus diterapkan dalam sistem:

1. Pengguna wajib login sebelum mengakses fitur internal.
2. Hak akses ditentukan berdasarkan role pengguna.
3. Admin dapat mengakses fungsi transaksi yang sama dengan Kasir.
4. Kasir hanya dapat mengakses transaksi dan pembayaran.
5. Setiap menu yang dijual harus memiliki data harga.
6. Setiap menu yang menggunakan bahan baku harus memiliki resep untuk perhitungan stok.
7. Sistem memeriksa ketersediaan bahan baku sebelum transaksi dilanjutkan.
8. Stok bahan baku berkurang setelah transaksi berhasil disimpan.
9. Pembayaran Tunai harus mencukupi total transaksi.
10. Pembayaran QRIS memerlukan konfirmasi penerimaan pembayaran oleh Kasir.
11. Menu yang sudah memiliki riwayat transaksi tidak boleh dihapus permanen.
12. Bahan baku yang masih digunakan dalam resep tidak boleh dihapus.
13. Stok minimum digunakan sebagai batas untuk memberikan peringatan.
14. Selisih tutup kasir lebih dari 10% membutuhkan catatan penjelasan.

---

## 7. Validation & Error States

| Kondisi | Respons Sistem |
|---|---|
| Username/password salah | Username atau password salah |
| Login gagal 3 kali | Akun diblokir selama 5 menit |
| Harga menu negatif | Harga harus berupa angka positif |
| Stok bahan baku negatif | Stok harus berupa angka positif |
| Takaran resep tidak valid | Takaran harus berupa angka positif |
| Bahan baku tidak ditemukan | Bahan baku tidak ditemukan |
| Stok tidak mencukupi | Stok [Nama Bahan] tidak mencukupi |
| Stok mencapai batas minimum | Stok [Nama Bahan] menipis, segera belanja! |
| Pembayaran Tunai kurang | Uang kurang Rp [X] |
| Kembalian tidak tersedia | Uang kembalian tidak tersedia |
| QRIS gagal/dibatalkan | Kembali ke halaman pesanan |
| Menu memiliki riwayat transaksi | Ubah status menjadi Hidden |
| Bahan baku digunakan resep | Hapus resep terlebih dahulu |
| Tidak ada data laporan | Belum ada data transaksi untuk periode ini |

---

## 8. Non-Functional Requirements

### 8.1 Usability

- Tampilan aplikasi sederhana dan konsisten.
- Navigasi utama mudah dipahami.
- Label dan informasi menggunakan Bahasa Indonesia.
- Ukuran teks isi minimal 14 px.
- Tombol utama mudah dikenali.
- Tombol penghapusan menggunakan warna merah dan konfirmasi.
- Pesan kesalahan ditampilkan melalui toast notification.
- Menu yang stoknya habis diberi label "Habis".
- Proses transaksi dibuat singkat dan mudah digunakan.

### 8.2 Performance

- Halaman login dan dashboard dimuat maksimal 3 detik pada koneksi normal.
- Perpindahan antarmenu maksimal 3 detik.
- Penyimpanan transaksi, validasi stok, dan penampilan struk maksimal 3 detik setelah konfirmasi pembayaran.
- Pembuatan laporan dan ekspor PDF maksimal 10 detik.
- Sistem mendukung minimal dua pengguna secara bersamaan.
- Pembaruan stok dilakukan secara langsung setelah transaksi tersimpan.

### 8.3 Security

- Password disimpan menggunakan hashing bcrypt.
- Pertukaran data menggunakan HTTPS.
- Hak akses dibatasi berdasarkan role.
- Login diblokir sementara setelah tiga kali kegagalan selama lima menit.
- Halaman internal hanya dapat diakses setelah login.
- Menu yang memiliki riwayat transaksi tidak dihapus permanen.
- Seluruh input divalidasi di sisi server.
- Selisih tutup kasir lebih dari 10% dicatat untuk kebutuhan audit.

### 8.4 Compatibility & Environment

- Aplikasi berbasis web dan tidak memerlukan instalasi pada perangkat pengguna.
- Browser yang didukung: Google Chrome dan Microsoft Edge versi terbaru.
- Sistem dioptimalkan untuk laptop dengan resolusi minimal 1366 × 768 dan tablet landscape.
- Sistem operasi acuan: Windows 11.
- Spesifikasi perangkat minimum: RAM 4 GB dan prosesor Intel Core i3/AMD Ryzen 3.
- Koneksi internet acuan minimal 5 Mbps.

---

## 9. Technical Overview

| Komponen | Teknologi/Keterangan |
|---|---|
| Platform | Web Application |
| Framework | Laravel 13 (mengikuti lingkungan pengembangan aktual) |
| Arsitektur | MVC (Model-View-Controller) |
| Database | MySQL |
| Browser | Google Chrome dan Microsoft Edge |
| Communication | HTTPS |
| Password Security | Bcrypt |

Catatan: Versi Laravel diselaraskan dengan lingkungan pengembangan aktual, yaitu Laravel 13 dengan PHP 8.3. SRS menyebutkan Laravel dengan pendekatan MVC dan MySQL.

---

## 10. Prototype & UI Requirements

Bagian ini menjadi pedoman khusus untuk pembuatan prototype Anggito POS di Google Stitch.

### 10.1 Identitas Produk

- Nama aplikasi: Anggito POS.
- Nama usaha: Street Coffee · Tambak Boyo.
- Bahasa antarmuka: Bahasa Indonesia.
- Gaya desain: Minimalis, modern, sederhana, dan mudah digunakan.

### 10.2 Struktur Navigasi Desktop

Admin:

- Ringkasan
- Transaksi
- Menu
- Bahan Baku & Resep
- Laporan & Keuangan

Kasir:

- Transaksi

Navigasi desktop menggunakan sidebar di sebelah kiri dan area konten di sebelah kanan.

### 10.3 Struktur Navigasi Mobile

- Menggunakan Bottom Navigation.
- Fungsi navigasi mengikuti hak akses masing-masing role.
- Fitur tetap konsisten dengan versi desktop.

### 10.4 Ketentuan Tampilan Transaksi

- Menu dan keranjang ditampilkan berdampingan.
- Kategori menu: Semua Menu, Kopi, Non Kopi, dan Makanan.
- Produk contoh: Americano, Dark Coco, dan Saltbread.
- Tidak menggunakan gambar produk pada kartu menu.
- Metode pembayaran hanya Tunai dan QRIS.
- Tombol konfirmasi pembayaran menggunakan label "Konfirmasi Pembayaran".
- Setelah transaksi berhasil, tampilkan struk digital.

### 10.5 Ketentuan Konsistensi

- Admin dan Kasir menggunakan tampilan transaksi yang identik.
- Sidebar desktop memiliki struktur dan kotak navigasi yang konsisten pada setiap halaman Admin.
- Komponen tombol, input, tabel, kartu, dan modal menggunakan pola visual yang sama.
- Setiap fitur memiliki kondisi normal, berhasil, gagal, kosong, dan konfirmasi jika diperlukan.
- Tidak menambahkan fitur yang tidak termasuk dalam ruang lingkup sistem.

---

## 11. Development Priority

| Prioritas | Modul | Keterangan |
|---|---|---|
| Prioritas 1 | Autentikasi Sistem | Akses dan pembagian role |
| Prioritas 1 | Transaksi Penjualan | Proses utama penjualan |
| Prioritas 1 | Bahan Baku & Resep | Validasi dan pengurangan stok |
| Prioritas 2 | Data Menu | Pengelolaan data produk |
| Prioritas 3 | Laporan & Keuangan | Dashboard, tutup kasir, dan laporan |

Prioritas di atas merupakan usulan pengorganisasian prototype dan pengembangan. SRS secara khusus menyatakan transaksi dan manajemen stok sebagai fokus MVP awal, sementara dashboard dan model keuangan dikembangkan pada sprint berikutnya.

---

## 12. Open Decisions & Clarifications

Beberapa hal perlu dikonfirmasi sebelum PRD dinyatakan final.

| No. | Topik | Ketentuan SRS | Keputusan/Status |
|---|---|---|---|
| 1 | Hak akses Admin | Tabel karakteristik pengguna lama membatasi Admin pada SCP-001 sampai SCP-005, tetapi bagian keamanan menyebut Admin memiliki akses SCP-001 sampai SCP-007. | Prototype mengikuti keputusan terbaru: Admin juga dapat melakukan transaksi. |
| 2 | Gambar menu | SRS mencantumkan gambar sebagai atribut data menu. | Prototype menggunakan kartu menu tanpa gambar. |
| 3 | MVP | SRS membatasi MVP pada transaksi dan stok. | Prototype tetap menampilkan seluruh lima modul. |
| 4 | Navigasi mobile | SRS lebih berfokus pada laptop dan tablet landscape. | Prototype juga menggunakan Bottom Navigation pada mobile. |
| 5 | Dashboard | SRS mencantumkan pendapatan, jumlah transaksi, dan menu terlaris. | Visualisasi grafik dapat ditambahkan sebagai representasi data dashboard, dengan jenis grafik mengikuti kebutuhan data. |

---

## 13. Document Status

Dokumen ini merupakan draf Product Requirements Document untuk Anggito POS. Dokumen digunakan sebagai acuan kebutuhan produk, alur pengguna, aturan bisnis, dan pembuatan prototype.

Perubahan kebutuhan sistem harus diperbarui pada dokumen ini agar prototype dan implementasi tetap konsisten.

**End of Document**
