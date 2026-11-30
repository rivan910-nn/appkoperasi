<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanAngsuranExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection(): Collection
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Nomor Pinjaman',
            'Nama Anggota',
            'Angsuran Ke',
            'Jatuh Tempo',
            'Pokok',
            'Bunga',
            'Total Tagihan',
            'Total Dibayar',
            'Status',
        ];
    }

    public function map($angsuran): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $angsuran->pinjaman->kode_pinjaman ?? '-',
            $angsuran->pinjaman->anggota->nama ?? '-',
            $angsuran->angsuran_ke ?? '-',
            $angsuran->jatuh_tempo
                ? date('d-m-Y', strtotime($angsuran->jatuh_tempo))
                : '-',
            $angsuran->pokok ?? 0,
            $angsuran->bunga ?? 0,
            $angsuran->total_tagihan ?? 0,
            $angsuran->total_dibayar ?? 0,
            ucfirst($angsuran->status ?? '-'),
        ];
    }
}
