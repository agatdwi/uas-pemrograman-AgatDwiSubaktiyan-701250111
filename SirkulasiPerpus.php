<?php 

class SirkulasiPerpus
{
    private $namaPerpus;
    private $daftarTransaksi = [];

    public function __construct($namaPerpus)
    {
        $this->namaPerpus = $namaPerpus;

        if (!isset($_SESSION['transaksi_perpus']) || !is_array($_SESSION['transaksi_perpus'])) {
            $_SESSION['transaksi_perpus'] = [];
        }

        if (!isset($_SESSION['transaksi_perpus_seed_v1'])) {
            $dataContoh = [
                [
                    'peminjam' => 'agat',
                    'tipe_anggota' => 'Mahasiswa',
                    'judul_buku' => 'apa aja',
                    'lama_pinjam' => 7,
                    'batas_hari' => 7,
                    'hari_telat' => 0,
                    'denda' => 0,
                    'label_status' => 'Tepat Waktu',
                    'warna_status' => 'success',
                    'status_kembali' => false
                ],
                [
                    'peminjam' => 'zeeetrt',
                    'tipe_anggota' => 'Dosen',
                    'judul_buku' => 'apa aja',
                    'lama_pinjam' => 7,
                    'batas_hari' => 14,
                    'hari_telat' => 0,
                    'denda' => 0,
                    'label_status' => 'Tepat Waktu',
                    'warna_status' => 'success',
                    'status_kembali' => false
                ]
            ];

            foreach ($dataContoh as $contoh) {
                $sudahAda = false;
                foreach ($_SESSION['transaksi_perpus'] as $transaksi) {
                    if (
                        isset($transaksi['peminjam'], $transaksi['judul_buku']) &&
                        strcasecmp($transaksi['peminjam'], $contoh['peminjam']) === 0 &&
                        strcasecmp($transaksi['judul_buku'], $contoh['judul_buku']) === 0
                    ) {
                        $sudahAda = true;
                        break;
                    }
                }

                if (!$sudahAda) {
                    $_SESSION['transaksi_perpus'][] = $contoh;
                }
            }

            $_SESSION['transaksi_perpus_seed_v1'] = true;
        }
        $this->daftarTransaksi = &$_SESSION['transaksi_perpus'];
    }
    public function getNamaPerpus()
    {
        return $this->namaPerpus;
    }

    public function catatPeminjaman($peminjam, $tipeAnggota, $judulBuku, $lamaPinjam)
    {
        $peminjam = trim($peminjam);
        $judulBuku = trim($judulBuku);
        $lamaPinjam = (int)$lamaPinjam;

        if ($peminjam === '' || $judulBuku === ''){
            return ['status' => 'danger', 'pesan' => 'nama peminjam dan judul buku tidak boleh kosong!'];
        }
        if ($lamaPinjam < 1 || $lamaPinjam > 60){
                        return ['status' => 'danger', 'pesan' => 'lama peminjaman harus 1 sampai 60 hari!'];
        }
         switch ($tipeAnggota) {
             case 'Mahasiswa':
                 $batasHari = 7;
                 $tarifDenda = 1000;
                 break;
            case 'Dosen':
                 $batasHari = 14;
                 $tarifDenda = 500;
                 break;
            case 'Umum':
                 $batasHari = 5;
                 $tarifDenda = 2000;
                 break;
            default:
                 $batasHari = 3;
                 $tarifDenda = 2500;
                 break;
                      
         }
        $selisih = $lamaPinjam - $batasHari;

        if ($selisih <= 0) {
            $hariTelat = 0;
            $denda = 0;
            $labelStatus = 'Tepat Waktu';
            $warnaStatus = 'success';
        } elseif ($selisih <= 5) {
            $hariTelat = $selisih;
            $denda = ($hariTelat * $tarifDenda) + 5000;
            $labelStatus = 'Terlambat';
            $warnaStatus = 'warning';
        } else {
            $hariTelat = $selisih;
            $denda = ($hariTelat * $tarifDenda) + 5000;
            $labelStatus = 'Terlambat Berat';
            $warnaStatus = 'danger';
        }

        $this->daftarTransaksi[] = [
            'peminjam' => $peminjam,
            'tipe_anggota' => $tipeAnggota,
            'judul_buku' => $judulBuku,
            'lama_pinjam' => $lamaPinjam,
            'batas_hari' => $batasHari,
            'hari_telat' => $hariTelat,
            'denda' => $denda,
            'label_status' => $labelStatus,
            'warna_status' => $warnaStatus,
            'status_kembali' => false
        ];
            return ['status' => 'success', 'pesan' => "Peminjaman atas nama $peminjam berhasil dicatat ($labelStatus)!"];
    }
      public function getDaftarTransaksi($filter = 'semua')
      {
        if (strtolower($filter) === 'semua') {
            return $this->daftarTransaksi;
        }
        $hasil = [];
        foreach ($this->daftarTransaksi as $index => $item) {
            if (strtolower($filter) === 'aktif' && !$item['status_kembali']) {
                $hasil[$index] = $item;
            } elseif (strtolower($filter) === 'terlambat' && $item['hari_telat'] > 0) {
                $hasil[$index] = $item;
            } elseif (strtolower($filter) === 'tepat waktu' && $item['hari_telat'] === 0) {
                $hasil[$index] = $item;
            }
        }
        return $hasil;
      } 
      public function tandaiKembali($index)
      {
        if (!isset($this->daftarTransaksi[$index])) {
            return ['status' => 'danger', 'pesan' => 'Data transaksi tidak ditemukan.'];
        }
        if ($this->daftarTransaksi[$index]['status_kembali']) {
           return ['status' => 'info', 'pesan' => 'Transaksi ini sudah diselesaikan sebelumnya.'];
        }

           $this->daftarTransaksi[$index]['status_kembali'] = true;
           $nama = $this->daftarTransaksi[$index]['peminjam'];
             return ['status' => 'success', 'pesan' => "Buku milik $nama telah ditandai dikembalikan."];
    }

      public function hapusTransaksi($index)
      {
        if (!isset($this->daftarTransaksi[$index])) {
            return ['status' => 'danger', 'pesan' => 'Data transaksi tidak ditemukan.'];
        }

        $nama = $this->daftarTransaksi[$index]['peminjam'];
        unset($this->daftarTransaksi[$index]);
        $this->daftarTransaksi = array_values($this->daftarTransaksi);

        return ['status' => 'success', 'pesan' => "Transaksi atas nama $nama berhasil dihapus."];
      }

      public function hitungRingkasan()
      {
      $totalTransaksi = count($this->daftarTransaksi);
      $masihDipinjam = 0;
      $totalDenda = 0;

      foreach ($this->daftarTransaksi as $item) {
        if (!$item['status_kembali']) {
            $masihDipinjam++;
        }
        $totalDenda += $item['denda'];
      }
      return [ 
        'total_transaksi' => $totalTransaksi,
        'masih_dipinjam' => $masihDipinjam,
        'total_denda' => $totalDenda
      ];

    }
}
