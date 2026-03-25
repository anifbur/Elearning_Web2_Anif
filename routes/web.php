<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {

    $kota = $request->get('kota', 'Kota Bandung');

    try {
        $response = Http::post('https://equran.id/api/v2/imsakiyah', [
            "provinsi" => "Jawa Barat",
            "kabkota" => $kota
        ]);

        $json = $response->json();

        // 🔥 FIX: ambil bagian jadwal yang benar
        $jadwal = $json['data']['jadwal'] ?? [];

    } catch (\Exception $e) {
        $jadwal = [];
    }

    // 🔥 FALLBACK jika API gagal
    if (empty($jadwal)) {
        $jadwal = [
            [
                'tanggal' => '1 Ramadhan',
                'imsak' => '04:30',
                'subuh' => '04:40',
                'dzuhur' => '12:05',
                'ashar' => '15:20',
                'maghrib' => '18:00',
                'isya' => '19:10'
            ],
            [
                'tanggal' => '2 Ramadhan',
                'imsak' => '04:29',
                'subuh' => '04:39',
                'dzuhur' => '12:05',
                'ashar' => '15:21',
                'maghrib' => '18:00',
                'isya' => '19:10'
            ]
        ];
    }

    return view('imsakiyah', [
        'title' => 'Jadwal Imsakiyah Ramadhan',
        'subtitle' => 'Wilayah Jawa Barat - ' . $kota,
        'jadwal' => $jadwal
    ]);
});