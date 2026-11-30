<?php

namespace App\Exports;

use App\Models\Pinjaman;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanPinjamanExport implements FromCollection, WithHeadings, WithMapping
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
            'Tanggal Pengajuan',
            'Jumlah Pengajuan',
            'Jumlah Disetujui',
            'Status',
        ];
    }

    public function map($pinjaman): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $pinjaman->kode_pinjaman ?? '-',
            $pinjaman->anggota->nama ?? '-',
            $pinjaman->created_at
                ? $pinjaman->created_at->format('d-m-Y')
                : '-',
            $pinjaman->jumlah_pengajuan ?? 0,
            $pinjaman->jumlah_disetujui ?? 0,
            ucfirst($pinjaman->status ?? '-'),
        ];
    }
}
