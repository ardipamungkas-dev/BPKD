<?php

namespace App\Livewire\ImportData;

use App\Models\DataGaji;
use App\Models\DataTukin;
use App\Models\Skpd;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Rekap extends Component
{
    use WithPagination;

    public string $jenis = 'semua';
    public string $tahun = '';
    public string $modeBulan = 'rentang';
    public string $bulan = '';
    public string $bulanMulai = '';
    public string $bulanAkhir = '';
    public string $nama = '';
    public string $nip = '';
    public string $skpdId = '';

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user?->hasAnyRole(['MeGGi', 'Administrator', 'Operator']), 403);

        if ($user->hasRole('Operator')) {
            abort_unless($user->id_skpd, 403);
            $this->skpdId = (string) $user->id_skpd;
        }
    }

    public function updatedJenis(): void
    {
        $this->resetPage();
        $this->resetPage('detailsPage');
    }

    public function updatedTahun(): void
    {
        $this->resetPage();
        $this->resetPage('detailsPage');
    }

    public function updatedModeBulan(): void
    {
        $this->bulan = '';
        $this->bulanMulai = '';
        $this->bulanAkhir = '';
        $this->resetPage();
        $this->resetPage('detailsPage');
    }

    public function updatedBulan(): void
    {
        $this->resetPage();
    }

    public function updatedBulanMulai(): void
    {
        $this->resetPage();
    }

    public function updatedBulanAkhir(): void
    {
        $this->resetPage();
    }

    public function updatedNama(): void
    {
        $this->resetPage();
    }

    public function updatedNip(): void
    {
        $this->resetPage();
    }

    public function updatedSkpdId(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $this->resetPage();
        $this->resetPage('detailsPage');
    }

    public function resetFilters(): void
    {
        $this->jenis = 'semua';
        $this->tahun = '';
        $this->modeBulan = 'rentang';
        $this->bulan = '';
        $this->bulanMulai = '';
        $this->bulanAkhir = '';
        $this->nama = '';
        $this->nip = '';
        $this->skpdId = Auth::user()?->hasRole('Operator') ? (string) Auth::user()->id_skpd : '';
        $this->resetPage();
        $this->resetPage('detailsPage');
    }

    private function scopedQuery(string $model)
    {
        $query = $model::query();
        if (Auth::user()->hasRole('Operator')) {
            $query->where('id_skpd', Auth::user()->id_skpd);
        }
        return $query;
    }

    private function labelField(string $field): string
    {
        $label = str($field)->replace('_', ' ')->title()->toString();

        return str($label)
            ->replace(['Nip', 'Nik', 'Npwp', 'Skpd', 'Tpp', 'Pph', 'Iwp', 'Asn'], ['NIP', 'NIK', 'NPWP', 'SKPD', 'TPP', 'PPH', 'IWP', 'ASN'])
            ->toString();
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $summary = [];
        $rows = collect();
        $details = collect();
        $availableYears = collect();
        $skpds = collect();
        $tukinTotalsByNip = $this->scopedQuery(DataTukin::class)
            ->when($this->skpdId !== '' && ! Auth::user()->hasRole('Operator'), fn ($query) => $query->where('id_skpd', $this->skpdId))
            ->when($this->tahun !== '', fn ($query) => $query->whereYear('tgl_tukin', $this->tahun))
            ->when(trim($this->nama) !== '', fn ($query) => $query->where('nama_pegawai', 'like', '%' . trim($this->nama) . '%'))
            ->when(trim($this->nip) !== '', fn ($query) => $query->where('nip_pegawai', 'like', '%' . trim($this->nip) . '%'))
            ->when($this->tahun !== '' && $this->modeBulan === 'satu' && $this->bulan !== '', fn ($query) => $query->whereMonth('tgl_tukin', (int) $this->bulan))
            ->get()
            ->groupBy('nip_pegawai')
            ->map(fn ($records) => (float) $records->sum('jumlah_tpp'));

        foreach ([
            'gaji' => [DataGaji::class, 'tgl_gaji'],
            'tukin' => [DataTukin::class, 'tgl_tukin'],
        ] as $key => [$model, $dateColumn]) {
            $yearQuery = $this->scopedQuery($model)->whereNotNull($dateColumn);
            if ($this->skpdId !== '' && ! Auth::user()->hasRole('Operator')) {
                $yearQuery->where('id_skpd', $this->skpdId);
            }
            $availableYears = $availableYears->merge(
                (clone $yearQuery)->selectRaw("YEAR({$dateColumn}) as tahun")->distinct()->pluck('tahun')
            );

            if ($this->jenis !== 'semua' && $this->jenis !== $key) {
                continue;
            }

            $query = clone $yearQuery;
            if ($this->tahun !== '') {
                $query->whereYear($dateColumn, $this->tahun);
            }

            $nameColumn = $key === 'gaji' ? 'nama' : 'nama_pegawai';
            $nipColumn = $key === 'gaji' ? 'nip' : 'nip_pegawai';
            if (trim($this->nama) !== '') {
                $query->where($nameColumn, 'like', '%' . trim($this->nama) . '%');
            }
            if (trim($this->nip) !== '') {
                $query->where($nipColumn, 'like', '%' . trim($this->nip) . '%');
            }

            // Filter bulan hanya diterapkan ketika tahun dipilih agar periodenya jelas.
            if ($this->tahun !== '' && $this->modeBulan === 'satu' && $this->bulan !== '') {
                $query->whereMonth($dateColumn, (int) $this->bulan);
            }
            if ($this->tahun !== '' && $this->modeBulan === 'rentang' && ($this->bulanMulai !== '' || $this->bulanAkhir !== '')) {
                $bulanMulai = $this->bulanMulai !== '' ? (int) $this->bulanMulai : 1;
                $bulanAkhir = $this->bulanAkhir !== '' ? (int) $this->bulanAkhir : 12;
                if ($bulanMulai > $bulanAkhir) {
                    [$bulanMulai, $bulanAkhir] = [$bulanAkhir, $bulanMulai];
                }
                $query->whereMonth($dateColumn, '>=', $bulanMulai)
                    ->whereMonth($dateColumn, '<=', $bulanAkhir);
            }

            $recordsQuery = clone $query;

            $summary[$key] = [
                'total' => (clone $query)->sum('jumlah_ditransfer'),
                'jumlah' => (clone $query)->count(),
            ];

            $details = $details->merge(
                $recordsQuery
                    ->with('skpd:id,kode_skpd,nama_skpd')
                    ->orderBy($dateColumn)
                    ->get()
                    ->map(fn ($record) => [
                        'jenis' => $key === 'gaji' ? 'Gaji' : 'Tukin',
                        'tanggal' => $record->{$dateColumn},
                        'nip' => $record->{$key === 'gaji' ? 'nip' : 'nip_pegawai'},
                        'nama' => $record->{$key === 'gaji' ? 'nama' : 'nama_pegawai'},
                        'alamat' => $record->alamat,
                        'skpd' => $record->skpd?->nama_skpd ?? '-',
                        'total' => (float) $record->jumlah_ditransfer,
                        'ptkp' => $record->ptkp ?? '',
                        'jumlah_tukin' => $key === 'gaji' ? ($tukinTotalsByNip[$record->nip] ?? 0) : (float) $record->jumlah_tpp,
                        'fields' => collect($record->getAttributes())
                            ->except(['id', 'uuid', 'id_skpd', 'id_creator', 'nama_creator', 'created_at', 'updated_at', 'deleted_at'])
                            ->mapWithKeys(fn ($value, $field) => [$this->labelField($field) => $value])
                            ->prepend($record->skpd?->nama_skpd ?? '-', 'SKPD')
                            ->all(),
                    ])
            );

            $rows = $rows->merge(
                (clone $query)
                    ->selectRaw("YEAR({$dateColumn}) as tahun, MONTH({$dateColumn}) as bulan, COUNT(*) as jumlah, SUM(jumlah_ditransfer) as total")
                    ->groupByRaw("YEAR({$dateColumn}), MONTH({$dateColumn})")
                    ->get()
                    ->map(fn ($row) => [
                        'jenis' => $key === 'gaji' ? 'Gaji' : 'Tukin',
                        'tahun' => (int) $row->tahun,
                        'bulan' => (int) $row->bulan,
                        'jumlah' => (int) $row->jumlah,
                        'total' => (float) $row->total,
                    ])
            );
        }

        if (Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])) {
            $skpds = Skpd::query()
                ->where(function ($query) {
                    $query->whereHas('dataGajis')->orWhereHas('dataTukins');
                })
                ->orderBy('nama_skpd')
                ->get(['id', 'kode_skpd', 'nama_skpd']);
        }

        $sortedRows = $rows->sortBy([['tahun', 'desc'], ['bulan', 'desc'], ['jenis', 'asc']])->values();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginatedRows = new LengthAwarePaginator(
            $sortedRows->forPage($currentPage, 10)->values(),
            $sortedRows->count(),
            10,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
        $detailsPage = LengthAwarePaginator::resolveCurrentPage('detailsPage');
        $paginatedDetails = new LengthAwarePaginator(
            $details->forPage($detailsPage, 10)->values(),
            $details->count(),
            10,
            $detailsPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'pageName' => 'detailsPage']
        );

        return view('livewire.import-data.rekap', [
            'summary' => $summary,
            'rows' => $paginatedRows,
            'details' => $paginatedDetails,
            'availableYears' => $availableYears->unique()->sortDesc()->values(),
            'skpds' => $skpds,
        ]);
    }
}