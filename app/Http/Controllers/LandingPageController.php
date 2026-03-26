<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $heroData = [
            [
                'title' => 'Pantau Energi Surya Secara Real-Time',
                'desc'  => 'Kendali penuh atas produksi daya dan beban konsumsi listrik harian Anda.',
            ],
            [
                'title' => 'Manajemen Baterai Cerdas & Aman',
                'desc'  => 'Sistem pemantauan presisi untuk mencegah over-discharge dan memperpanjang umur baterai.',
            ],
            [
                'title' => 'Optimalkan Konsumsi, Tekan Biaya',
                'desc'  => 'Kalkulasi otomatis penghematan energi dari panel surya Anda.',
            ],
        ];

        $systemSpecs = [
            'Kapasitas Ideal'     => '500 Watt',
            'Rekomendasi Baterai' => 'LiFePO4 / VRLA',
            'Tipe Inverter'       => 'Pure Sine Wave (PSW)',
            'Sistem Kontrol'      => 'MPPT Charge Controller',
        ];

        $features = [
            [
                'title' => 'Monitoring Tegangan',
                'icon'  => 'bi-lightning-charge-fill',
            ],
            [
                'title' => 'Kalkulasi Daya (Wh/kWh)',
                'icon'  => 'bi-bar-chart-fill',
            ],
            [
                'title' => 'Notifikasi Anomali Suhu',
                'icon'  => 'bi-thermometer-high',
            ],
        ];

        return view('pages.landing.index', compact('heroData', 'systemSpecs', 'features'));
    }
}
