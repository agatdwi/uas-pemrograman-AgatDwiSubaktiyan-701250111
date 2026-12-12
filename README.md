# Sistem Sirkulasi dan Denda Perpustakaan

Aplikasi web sederhana untuk mencatat peminjaman buku, melihat status dan denda, serta mengelola pengembalian. Proyek ini dibuat menggunakan PHP OOP dan Bootstrap.

## Fitur

- Mencatat transaksi peminjaman buku.
- Menghitung batas pinjam dan denda berdasarkan tipe anggota.
- Menandai buku sebagai sudah dikembalikan.
- Menghapus transaksi.
- Memfilter daftar transaksi: Semua, Aktif, Tepat Waktu, dan Terlambat.
- Menampilkan ringkasan total transaksi, buku yang masih dipinjam, dan total denda.
- Menambahkan dua data contoh (`agat` dan `zeeetrt`) sekali per session.

## Teknologi

- PHP 7 atau lebih baru
- Apache (misalnya melalui XAMPP)
- Bootstrap 5.3.3 melalui CDN, sehingga browser perlu akses internet untuk memuat CSS dan JavaScript Bootstrap.

Tidak diperlukan database. Data transaksi disimpan pada `$_SESSION` PHP, sehingga berlaku untuk session browser yang sedang digunakan.

## Menjalankan dengan XAMPP

1. Salin atau letakkan folder proyek ini di `C:\xampp\htdocs\tugasuas`.
2. Jalankan **Apache** dari XAMPP Control Panel.
3. Buka alamat berikut di browser:

   [http://localhost/tugasuas/](http://localhost/tugasuas/)

## Cara menggunakan

1. Isi nama peminjam, tipe anggota, judul buku, dan durasi pinjam.
2. Pilih **Simpan Transaksi** untuk mencatat peminjaman.
3. Gunakan tombol filter pada bagian daftar untuk menyaring transaksi.
4. Pilih **Tandai Kembali** saat buku sudah dikembalikan.
5. Pilih **Hapus** untuk menghapus transaksi; browser akan meminta konfirmasi.

Nama peminjam dan judul buku wajib diisi. Durasi peminjaman harus antara 1 dan 60 hari.

## Batas pinjam dan denda

| Tipe anggota | Batas pinjam | Denda per hari keterlambatan |
| --- | ---: | ---: |
| Mahasiswa | 7 hari | Rp1.000 |
| Dosen | 14 hari | Rp500 |
| Umum | 5 hari | Rp2.000 |

Jika terlambat, denda dihitung dari jumlah hari keterlambatan dikalikan tarif anggota, ditambah biaya administrasi Rp5.000. Status keterlambatan ditampilkan sebagai **Terlambat** sampai 5 hari, dan **Terlambat Berat** jika lebih dari 5 hari.

## Penyimpanan data

Data tersimpan di session PHP, bukan di database atau file permanen. Data dapat hilang ketika session berakhir atau session browser dihapus. Data contoh ditambahkan satu kali per session; menghapus data contoh tidak akan membuatnya muncul kembali selama session yang sama.

## Struktur file

- `index.php` — halaman utama, formulir, ringkasan, filter, dan daftar transaksi.
- `SirkulasiPerpus.php` — logika transaksi, perhitungan denda, status pengembalian, dan data session.
