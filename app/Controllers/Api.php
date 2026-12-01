<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PemasukanUangModel;

class Api extends BaseController
{
    private string $cacheFile = WRITEPATH . 'sensor_cache.txt';

    private const MAP_NOMINAL = [
        'Rp.1.000.00'   => 1000,
        'Rp.2.000.00'   => 2000,
        'Rp.5.000.00'   => 5000,
        'Rp.10.000.00'  => 10000,
        'Rp.20.000.00'  => 20000,
        'Rp.50.000.00'  => 50000,
        'Rp.100.000.00' => 100000,
    ];

    // Endpoint POST: /api/kirim-sensor (dari ESP32)
    public function kirimSensor()
    {
        $c          = $this->request->getPost('c');
        $r_pct      = $this->request->getPost('r_pct');
        $g_pct      = $this->request->getPost('g_pct');
        $b_pct      = $this->request->getPost('b_pct');
        $kategori   = $this->request->getPost('kategori');
        $totalSaldo = $this->request->getPost('total_saldo');

        if ($kategori !== null && $kategori !== '') {
            $kategoriStr = trim((string) $kategori);
            $cInt        = (int) ($c ?? 0);
            $rInt        = (int) ($r_pct ?? 0);
            $gInt        = (int) ($g_pct ?? 0);
            $bInt        = (int) ($b_pct ?? 0);
            $saldoInt    = (int) ($totalSaldo ?? 0);

            // 1. Tetap update cache untuk dashboard live
            $dataSensor = [
                'c'           => $cInt,
                'r_pct'       => $rInt,
                'g_pct'       => $gInt,
                'b_pct'       => $bInt,
                'kategori'    => $kategoriStr,
                'total_saldo' => $saldoInt,
                'waktu'       => date('H:i:s'),
                'ts_ms'       => (int) floor(microtime(true) * 1000),
            ];

            file_put_contents($this->cacheFile, json_encode($dataSensor), LOCK_EX);

            // 2. Simpan ke tabel historis HANYA jika kategori adalah nominal uang valid
            $statusDb = 'ignored';
            if (isset(self::MAP_NOMINAL[$kategoriStr])) {
                $nominal = self::MAP_NOMINAL[$kategoriStr];
                $model   = new PemasukanUangModel();

                if (!$model->cekDuplikatTerbaru($nominal, 3)) {
                    $model->insert([
                        'kategori'            => $kategoriStr,
                        'nominal'             => $nominal,
                        'total_saldo_sesudah' => $saldoInt,
                        'c_val'               => $cInt,
                        'r_pct'               => $rInt,
                        'g_pct'               => $gInt,
                        'b_pct'               => $bInt,
                        'created_at'          => date('Y-m-d H:i:s'),
                    ]);
                    $statusDb = 'saved';
                } else {
                    $statusDb = 'duplicate_skipped';
                }
            }

            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Data diterima!',
                'db_status' => $statusDb,
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status'  => 'error',
            'message' => 'Data kosong!',
        ]);
    }

    // Endpoint GET: /api/get-live (untuk AJAX dashboard)
    public function getLive()
    {
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

        if (!is_file($this->cacheFile)) {
            return $this->response->setJSON([
                'status_perangkat' => 'OFFLINE',
                'status_sensor'    => 'TIDAK TERDETEKSI',
                'c'                => 0,
                'r_pct'            => 0,
                'g_pct'            => 0,
                'b_pct'            => 0,
                'total_saldo'      => 0,
                'kategori'         => 'Menunggu Sensor...',
                'waktu'            => '-',
            ]);
        }

        clearstatcache(true, $this->cacheFile);
        $fileTime = filemtime($this->cacheFile);
        if ($fileTime && (time() - $fileTime) > 4) {
            return $this->response->setJSON([
                'status_perangkat' => 'ESP32 DOWN / OFFLINE',
                'status_sensor'    => 'TIDAK MERESPONS',
                'c'                => 0,
                'r_pct'            => 0,
                'g_pct'            => 0,
                'b_pct'            => 0,
                'total_saldo'      => 0,
                'kategori'         => 'Perangkat Terputus',
                'waktu'            => '-',
            ]);
        }

        $jsonData = file_get_contents($this->cacheFile);
        $data = json_decode($jsonData ?: '', true);

        if (!is_array($data)) {
            return $this->response->setJSON([
                'status_perangkat' => 'OFFLINE',
                'status_sensor'    => 'TIDAK TERDETEKSI',
                'c'                => 0,
                'r_pct'            => 0,
                'g_pct'            => 0,
                'b_pct'            => 0,
                'total_saldo'      => 0,
                'kategori'         => 'Menunggu Sensor...',
                'waktu'            => '-',
            ]);
        }

        $data['status_perangkat'] = 'CONNECTED';
        $data['status_sensor']    = 'NORMAL (OK)';
        $data['total_saldo']      = (int) ($data['total_saldo'] ?? 0);

        return $this->response->setJSON($data);
    }
}