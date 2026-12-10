<?php

namespace App\Exports;

use App\Models\KasRayon;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KasExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected ?string $bulan;
    protected ?string $tahun;
    protected int $nomor = 0;

    public function __construct(?string $bulan = null, ?string $tahun = null)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function collection(): Enumerable
    {
        $query = KasRayon::with('siswa');

        if (! empty($this->bulan)) {
            $query->whereMonth('tanggal', $this->bulan);
        }

        if (! empty($this->tahun)) {
            $query->whereYear('tanggal', $this->tahun);
        }

        return $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Nama Siswa',
            'Bulan Tagihan',
            'Keterangan',
            'Jenis',
            'Saldo Awal (Rp)',
            'Nominal (Rp)',
            'Saldo Akhir (Rp)',
            'Di-input Oleh',
        ];
    }

    public function map(mixed $row): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            date('d M Y', strtotime($row->tanggal)),
            $row->siswa ? $row->siswa->nama : '-',
            $row->bulan_tagihan ?: '-',
            $row->keterangan,
            $row->jenis === 'masuk' ? 'Pemasukan' : 'Pengeluaran',
            $row->saldo_awal,
            $row->nominal,
            $row->saldo_akhir,
            $row->diinput_oleh,
        ];
    }
}
