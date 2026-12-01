<?php

namespace App\Models;

use CodeIgniter\Model;

class PemasukanUangModel extends Model
{
    protected $table            = 'pemasukan_uang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'kategori',
        'nominal',
        'total_saldo_sesudah',
        'c_val',
        'r_pct',
        'g_pct',
        'b_pct',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function cekDuplikatTerbaru(int $nominal, int $detik = 3): bool
    {
        $batasWaktu = date('Y-m-d H:i:s', time() - $detik);

        $row = $this->where('nominal', $nominal)
            ->where('created_at >=', $batasWaktu)
            ->orderBy('id', 'DESC')
            ->first();

        return $row !== null;
    }

    private function terapkanFilter(\CodeIgniter\Database\BaseBuilder $builder, array $filter): void
    {
        $dari   = trim((string) ($filter['dari'] ?? ''));
        $sampai = trim((string) ($filter['sampai'] ?? ''));

        if ($dari !== '') {
            $builder->where('created_at >=', $dari . ' 00:00:00');
        }

        if ($sampai !== '') {
            $builder->where('created_at <=', $sampai . ' 23:59:59');
        }
    }

    public function ambilRiwayatTerfilter(array $filter, int $limit = 200): array
    {
        $builder = $this->db->table($this->table);
        $this->terapkanFilter($builder, $filter);

        return $builder->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function ambilRingkasanTerfilter(array $filter): array
    {
        $builder = $this->db->table($this->table);
        $builder->select('COALESCE(SUM(nominal), 0) AS total_pemasukan, COUNT(*) AS jumlah_lembar');
        $this->terapkanFilter($builder, $filter);

        $row = $builder->get()->getRowArray();

        return [
            'total_pemasukan' => (int) ($row['total_pemasukan'] ?? 0),
            'jumlah_lembar'   => (int) ($row['jumlah_lembar'] ?? 0),
        ];
    }

    public function ambilRekapanPerPecahan(array $filter): array
    {
        $builder = $this->db->table($this->table);
        $builder->select('kategori, nominal, COUNT(*) AS jumlah_lembar, COALESCE(SUM(nominal), 0) AS subtotal');
        $this->terapkanFilter($builder, $filter);

        return $builder->groupBy('kategori, nominal')
            ->orderBy('nominal', 'DESC')
            ->get()
            ->getResultArray();
    }
}