<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanSimpananExport implements FromCollection, WithHeadings, WithMapping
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
            'Nama Anggota',
            'Jenis Simpanan',
            'Nominal',
            'Tanggal Transaksi',
            'Status',
        ];
    }

    public function map($simpanan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $simpanan->anggota->nama ?? '-',
            ucfirst($simpanan->jenis ?? '-'),
            $simpanan->nominal ?? 0,
            $simpanan->tanggal_transaksi
                ? date('d-m-Y', strtotime($simpanan->tanggal_transaksi))
                : '-',
            ucfirst($simpanan->status ?? '-'),
        ];
    }
}
