<?php

namespace App\Controllers;

use App\Models\PemasukanUangModel;

class Rekapan extends BaseController
{
    public function index()
    {
        $model = new PemasukanUangModel();

        $filter = [
            'dari'   => trim((string) ($this->request->getGet('dari') ?? '')),
            'sampai' => trim((string) ($this->request->getGet('sampai') ?? '')),
        ];

        $data = [
            'filter'      => $filter,
            'ringkasan'   => $model->ambilRingkasanTerfilter($filter),
            'pecahan'     => $model->ambilRekapanPerPecahan($filter),
            'riwayat'     => $model->ambilRiwayatTerfilter($filter, 200),
            'labelFilter' => $this->buatLabelFilter($filter),
        ];

        return view('kotak_amal/rekapan', $data);
    }

    private function buatLabelFilter(array $filter): string
    {
        $dari   = $filter['dari'];
        $sampai = $filter['sampai'];

        if ($dari !== '' && $sampai !== '') {
            return 'Rentang ' . $dari . ' s/d ' . $sampai;
        }
        if ($dari !== '') {
            return 'Mulai Tanggal ' . $dari;
        }
        if ($sampai !== '') {
            return 'Sampai Tanggal ' . $sampai;
        }

        return 'Semua Waktu';
    }
}