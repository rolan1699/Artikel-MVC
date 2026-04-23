<?php

namespace App\Controllers;

class Artikel extends BaseController
{
    private $dataArtikel = [
        [
            'id' => 1,
            'judul' => 'Belajar CodeIgniter 4',
            'penulis' => 'Kelompok 4',
            'tanggal' => '2026-04-24',
            'isi' => 'CodeIgniter 4 adalah framework PHP yang menerapkan konsep MVC sehingga memudahkan pembuatan aplikasi web yang terstruktur.'
        ],
        [
            'id' => 2,
            'judul' => 'Pengenalan Konsep MVC',
            'penulis' => 'Kelompok 4',
            'tanggal' => '2026-04-24',
            'isi' => 'MVC terdiri dari Model, View, dan Controller. View menampilkan data, Controller mengatur logika, dan Model mengelola data.'
        ],
        [
            'id' => 3,
            'judul' => 'Controller dan View pada CodeIgniter',
            'penulis' => 'Kelompok 4',
            'tanggal' => '2026-04-24',
            'isi' => 'Pada tugas ini fokus pembahasan adalah Controller dan View, di mana data artikel ditulis dalam bentuk array langsung di dalam controller.'
        ]
    ];

    public function index()
    {
        $data = [
            'title' => 'Home',
            'artikel' => $this->dataArtikel
        ];

        return view('template/header', $data)
            . view('artikel/home', $data)
            . view('template/footer');
    }

    public function detail($id)
    {
        $artikelDipilih = null;

        foreach ($this->dataArtikel as $artikel) {
            if ($artikel['id'] == $id) {
                $artikelDipilih = $artikel;
                break;
            }
        }

        if ($artikelDipilih == null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Artikel tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Artikel',
            'artikel' => $artikelDipilih
        ];

        return view('template/header', $data)
            . view('artikel/detail', $data)
            . view('template/footer');
    }

    public function tentang()
    {
        $data = [
            'title' => 'Tentang Website'
        ];

        return view('template/header', $data)
            . view('artikel/tentang', $data)
            . view('template/footer');
    }

    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Artikel'
        ];

        return view('template/header', $data)
            . view('artikel/tambah', $data)
            . view('template/footer');
    }
}