<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda
     */
    public function index()
    {
        $data = [
            'title' => 'Beranda - Sistem Pakar Gangguan Tidur',
            'features' => [
                [
                    'icon' => 'bi-clipboard-pulse',
                    'title' => 'Diagnosa Cepat',
                    'description' => 'Diagnosa gangguan tidur dalam hitungan menit dengan sistem pakar berbasis AI'
                ],
                [
                    'icon' => 'bi-shield-check',
                    'title' => 'Akurat & Terpercaya',
                    'description' => 'Menggunakan algoritma machine learning dengan akurasi tinggi'
                ],
                [
                    'icon' => 'bi-graph-up',
                    'title' => 'Riwayat Lengkap',
                    'description' => 'Simpan dan pantau perkembangan kesehatan tidur Anda'
                ],
                [
                    'icon' => 'bi-file-earmark-text',
                    'title' => 'Rekomendasi Personal',
                    'description' => 'Dapatkan saran dan rekomendasi berdasarkan hasil diagnosa'
                ]
            ],
            'disorders' => [
                [
                    'name' => 'Insomnia',
                    'description' => 'Kesulitan untuk tidur atau tetap tidur',
                    'icon' => 'bi-moon'
                ],
                [
                    'name' => 'Sleep Apnea',
                    'description' => 'Gangguan pernapasan saat tidur',
                    'icon' => 'bi-wind'
                ],
                [
                    'name' => 'Narcolepsy',
                    'description' => 'Kantuk berlebihan di siang hari',
                    'icon' => 'bi-cloud-moon'
                ]
            ]
        ];

        return view('home', $data);
    }

    /**
     * Halaman tentang
     */
    public function tentang()
    {
        return view('tentang', [
            'title' => 'Tentang Kami - SleepExpert'
        ]);
    }

    /**
     * Halaman kontak
     */
    public function kontak()
    {
        return view('kontak', [
            'title' => 'Kontak - SleepExpert'
        ]);
    }
}