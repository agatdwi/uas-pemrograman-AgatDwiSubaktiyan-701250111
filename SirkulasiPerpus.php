<?php 

class SirkulasiPerpus
{
    private $namaPerpus;
    private $daftarTransaksi = [];

    public function __construct($namaPerpus)
    {
        $this->namaPerpus = $namaPerpus;

        if(!isset($_SESSION['transaksi_perpus'])) {
            $_SESSION['transaksi_perpus'] = [
                [
                    'peminjam' => 'agat',
                    'tipe_anggota' => 'mahasiswa',
                    'judul_buku' => 'apa aja',
                    'lama_pinjam' => 7,
                    'batas_hari'  => 8,
                    'hari_telat'  => 1,
                    'denda' => 0,
                    'label_status' => 'Tepat waktu',
                    'warna_status' => 'success',
                    'status_kembali' => false

                ],
                [
                      'peminjam' => 'zeeetrt',
                    'tipe_anggota' => 'dosen',
                    'judul_buku' => 'apa aja',
                    'lama_pinjam' => 7,
                    'batas_hari'  => 6,
                    'hari_telat'  => 0,
                    'denda' => 0,
                    'label_status' => 'Tepat waktu',
                    'warna_status' => 'success',
                    'status_kembali' => false
                ]
            ];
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
            case 'Mahasiswa';
                 $batasHari = 7;
                 $tarifDenda = 1000;
                 break;
            case 'Dosen':
                 $batasHari = 14;
                 $tarifDenda = 500;
            case 'Umum':
                 $batasHari = 5;
                 $tarifDenda = 2000;
            default:
                 $batasHari = 3;
                 $tarifDenda = 2500;
                      
         }
        $selisih = $lamaPinjam = $batasHari;

        if($selisih <= 0) {
            $hariTelat = 0;
            $denda = 0;
            $labelStatus = 0;
            $warnaStatus = 0;
        } elseif ($selisih <= 5) {
            $hariTelat = $selisih;
            $denda = ($hariTelat * $tarifDenda) + 5000;
            $labelStatus = 'terlambat Berat';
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
            return ['status' => 'danger', 'pesan' => "Peminjaman atas nama $peminjam berhasil dicatat ($labelStatus)!"];
    }
      public function getDaftarTransaksi($filter = 'semua')
      {
        if ($filter === 'semua') {
            return $this->daftarTransaksi;
        }
        $hasil = [];
        foreach ($this->daftarTransaksi as $index => $item) {
            if ($filter === 'aktif' && !$item['status_kembali']) {
                $hasil[$index] = $item;
            } elseif ($filter === 'Terlambar' && $item['hari_telat'] > 0) {
                $hasil[$index] = $item;
            } elseif ($filter === 'Tepat waktu' && $item['hari_telat'] === 0) {
                $hasil[$index] = $item;
            }
        }
        return $hasil;
      } 
      public function tandaiKembali($index)
      {
        if (!isset($this->daftarTransaksi[$index])) {
            return ['status' => 'danger'. 'pesan' => 'data transaksi tidak ditemukan'];
        }
        if ($this->daftarTransaksi[$index]) {
          return ['status' => 'danger'. 'pesan' => 'transaksi ini sudah diselesaikan sebelumnya'];
           }

           $this->daftarTransaksi[$index]['status_kembali'] = true;
           $nama = $this->daftarTransaksi[$index]['peminjam'];
            return ['status' => 'danger'. 'pesan' => "buku milik $nama telah ditandai dikembalikan"];
      }
      public function hitungRingkasan()
      {
      $totalTransaksi =count($this->daftarTransaksi);
      $masihDipinjam = 0;
      $totalDenda = 0;

      foreach ($this->daftarTransaksi as $item) {
        if (!$item['status_kembali']) {
            $masihDipinjam++;
        }
        $totalDenda += $item['denda'];
      }
      return [ 
        'total_transaksi' = $totalTransaksi,
        'masih_dipinjam' = $masihDipinjam,
        'total_denda' = $totalDenda
      ];

    }
}
