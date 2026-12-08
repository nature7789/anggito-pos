# DESIGN.md — Anggito POS

POS UMKM Street Coffee · Tambak Boyo · v1.0 Draft

## Prinsip

Simple · Consistent · Functional · Responsive · Readable

Web/Desktop dan App/Mobile memakai identitas visual, komponen, dan fungsi yang sama. Perbedaan hanya pada layout dan navigasi.

## Warna

| Nama | Hex | Penggunaan |
|---|---|---|
| Ivory White | `#FFFFF0` | Background utama |
| Royal Blue | `#4169E1` | Primary, tombol, elemen interaktif |
| White | `#FFFFFF` | Card, panel |
| Black | `#000000` | Teks utama |
| Light Gray | `#F2F2F2` | Border, elemen sekunder |
| Red | `#DC3545` | Error, hapus |
| Green | `#28A745` | Berhasil |
| Orange | `#F0A23B` | Peringatan |

- Teks putih hanya di atas latar biru/gelap.
- Warna status seperlunya.

## Tipografi

- Sans-serif modern.
- Ukuran teks minimal 14px.
- Heading tegas, label singkat, angka keuangan mudah dibaca.

## Ikon

- Outline / simple line, satu gaya konsisten.
- Tanpa ikon dekoratif.

## Komponen

Cards · Buttons · Input · Dropdown · Tables · Tabs · Badges · Modal · Toast · Search Bar · Navigation Items

## Layout

| Elemen | Web/Desktop | App/Mobile |
|---|---|---|
| Navigasi | Sidebar kiri | Bottom Navigation |
| Header | Full | Compact |
| Dashboard | Multi-kolom | 1 kolom / grid |
| Summary Cards | Grid horizontal | Grid ringkas |
| Tabel | Tabel penuh | List / scroll |
| Form | Fleksibel | Vertikal |
| Modal | Dialog tengah | Dialog mobile |

**Desktop:** Sidebar → Page Header → Summary Cards → Konten Utama → Info Pendukung

**Sidebar:** logo Anggito POS, nama usaha, navigasi, profil pengguna

**Mobile:** Compact Header → Konten → Bottom Navigation (konten tidak tertutup nav, tombol area sentuh cukup, hindari tabel banyak kolom)

## Navigasi

| Role | Menu |
|---|---|
| Admin | Ringkasan · Transaksi · Menu · Bahan Baku & Resep · Laporan & Keuangan |
| Kasir | Transaksi |

- Halaman Transaksi Admin identik dengan Kasir.
- Halaman aktif diberi penanda visual.

## Halaman

- **Login:** logo, username, password, tombol Login, pesan error jelas.
- **Dashboard:** total pendapatan, jumlah transaksi, grafik pendapatan, transaksi terbaru, menu terlaris, info stok.
- **Transaksi:** menu + keranjang berdampingan (desktop), kategori, tanpa gambar produk, catatan pesanan, pembayaran Tunai/QRIS, tombol "Konfirmasi Pembayaran", struk digital.
- **Menu:** daftar, pencarian, kategori, tambah/ubah, status, harga.
- **Bahan Baku & Resep:** daftar bahan, stok, indikator stok minimum, form resep.
- **Laporan & Keuangan:** ringkasan pendapatan, laporan penjualan, pengeluaran, laba rugi, filter periode, tutup kasir.

## State

Default · Hover · Active · Focus · Disabled · Loading · Success · Error · Empty

- Toast untuk notifikasi singkat.
- Modal untuk konfirmasi tindakan penting.
- Badge/indikator untuk status stok.

## Batasan

1. Tidak menambah fitur di luar scope.
2. Tidak mengubah alur bisnis.
3. Tidak ramai, variasi warna minimal.
4. Tanpa teks penjelasan panjang di UI.
5. Fungsi navigasi Web dan Mobile sama.

## Referensi

Screenshot dashboard dipakai sebagai acuan struktur layout (sidebar, header, cards, grafik, aktivitas), bukan menyalin fitur.
