<?php 

class SirkulasiPerpus
{
    private $namaPerpus;
    private $daftarTransaksi = [];

    public function __construct($namaPerpus)
    {
        $this->namaPerpus;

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
   

    }