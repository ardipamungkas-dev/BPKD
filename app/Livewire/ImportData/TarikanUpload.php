<?php

namespace App\Livewire\ImportData;

use App\Models\DataGaji;
use App\Models\DataTukin;
use App\Models\Skpd;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class TarikanUpload extends Component
{
    use WithPagination;

    public string $mode = 'bulanan';
    public string $tahun = '';
    public string $bulan = '';
    public string $bulanAkhir = '';
    public string $skpdId = '';
    public string $search = '';
    public int $perPage = 10;
    public ?array $result = null;

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user?->hasAnyRole(['MeGGi', 'Administrator', 'Operator']), 403);

        $this->tahun = (string) now()->year;
        $this->bulan = (string) now()->month;
        $this->bulanAkhir = (string) now()->month;

        if ($user->hasRole('Operator')) {
            abort_unless($user->id_skpd, 403);
            $this->skpdId = (string) $user->id_skpd;
        }
    }

    public function updatedMode(): void
    {
        $this->resetPage();
        $this->result = null;
    }

    public function updatedTahun(): void { $this->resetPage(); $this->result = null; }
    public function updatedBulan(): void { $this->resetPage(); $this->result = null; }
    public function updatedBulanAkhir(): void { $this->resetPage(); $this->result = null; }
    public function updatedSearch(): void { $this->resetPage(); }

    public function updatedSkpdId(): void
    {
        abort_unless(Auth::user()->hasAnyRole(['MeGGi', 'Administrator']), 403);
        $this->resetPage();
        $this->result = null;
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->mode = 'bulanan';
        $this->tahun = (string) now()->year;
        $this->bulan = (string) now()->month;
        $this->bulanAkhir = (string) now()->month;
        $this->search = '';
        $this->skpdId = Auth::user()->hasRole('Operator') ? (string) Auth::user()->id_skpd : '';
        $this->result = null;
        $this->resetPage();
    }

    public function generate(): void
    {
        $this->validate([
            'mode' => ['required', 'in:bulanan,akumulasi,setahun,akhir_tahun'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'bulan' => ['required_if:mode,bulanan', 'nullable', 'integer', 'between:1,12'],
            'bulanAkhir' => ['required_if:mode,akhir_tahun', 'nullable', 'integer', 'between:1,12'],
        ]);

        $this->result = [
            'mode' => $this->mode,
            'tahun' => (int) $this->tahun,
            'bulan' => $this->mode === 'bulanan' ? (int) $this->bulan : null,
            'bulanAkhir' => $this->mode === 'akhir_tahun' ? (int) $this->bulanAkhir : null,
        ];
        $this->resetPage();
    }

    private function baseQuery(string $model): Builder
    {
        $query = $model::query()->with('skpd:id,kode_skpd,nama_skpd');
        $user = Auth::user();

        if ($user->hasRole('Operator')) {
            $query->where('id_skpd', $user->id_skpd);
        } elseif ($this->skpdId !== '') {
            $query->where('id_skpd', $this->skpdId);
        }

        return $query;
    }

    private function applyPeriod(Builder $query, string $dateColumn): Builder
    {
        if (! $this->result) {
            return $query->whereRaw('1 = 0');
        }

        $query->whereYear($dateColumn, $this->result['tahun']);

        if ($this->result['mode'] === 'bulanan') {
            $query->whereMonth($dateColumn, $this->result['bulan']);
        } elseif ($this->result['mode'] === 'akhir_tahun') {
            $query->whereMonth($dateColumn, '<=', $this->result['bulanAkhir']);
        }

        return $query;
    }

    private function getCombinedRows(): array
    {
        if (! $this->result) {
            return [];
        }

        $sets = [];
        $mode = $this->result['mode'];
        $definitions = [
            ['gaji', DataGaji::class, 'tgl_gaji', 'nip', 'nama', 'jumlah_ditransfer'],
            ['tukin', DataTukin::class, 'tgl_tukin', 'nip_pegawai', 'nama_pegawai', 'jumlah_ditransfer'],
        ];

        foreach ($definitions as [$kind, $model, $dateColumn, $nipColumn, $nameColumn, $amountColumn]) {
            $query = $this->applyPeriod($this->baseQuery($model), $dateColumn);
            if ($this->search !== '') {
                $query->where(function (Builder $nested) use ($nipColumn, $nameColumn) {
                    $term = '%' . trim($this->search) . '%';
                    $nested->where($nipColumn, 'like', $term)->orWhere($nameColumn, 'like', $term);
                });
            }

            $records = $query->orderBy($dateColumn)->get();
            if ($mode === 'akumulasi' || $mode === 'akhir_tahun') {
                $records = $records->groupBy($nipColumn)->map(function ($employeeRecords) use ($kind, $nipColumn, $nameColumn, $amountColumn, $dateColumn) {
                    $first = $employeeRecords->first();
                    return [
                        'jenis' => $kind === 'gaji' ? 'Gaji' : 'Tukin',
                        'tanggal' => $first->{$dateColumn},
                        'nip' => $first->{$nipColumn},
                        'nama' => $first->{$nameColumn},
                        'skpd' => $first->skpd?->nama_skpd ?? '-',
                        'total' => (float) $employeeRecords->sum($amountColumn),
                        'jumlah_periode' => $employeeRecords->count(),
                    ];
                })->values();
            } else {
                $records = $records->map(fn ($record) => [
                    'jenis' => $kind === 'gaji' ? 'Gaji' : 'Tukin',
                    'tanggal' => $record->{$dateColumn},
                    'nip' => $record->{$nipColumn},
                    'nama' => $record->{$nameColumn},
                    'skpd' => $record->skpd?->nama_skpd ?? '-',
                    'total' => (float) $record->{$amountColumn},
                    'jumlah_periode' => 1,
                ]);
            }

            foreach ($records as $record) {
                $sets[] = $record;
            }
        }

        return $sets;
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $rows = collect($this->getCombinedRows())
            ->sortBy([['nama', 'asc'], ['jenis', 'asc']])
            ->values();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginated = new LengthAwarePaginator(
            $rows->forPage($currentPage, $this->perPage)->values(),
            $rows->count(),
            $this->perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
        $skpds = Auth::user()->hasAnyRole(['MeGGi', 'Administrator'])
            ? Skpd::query()->where(function ($query) {
                $query->whereHas('dataGajis')->orWhereHas('dataTukins');
            })->orderBy('nama_skpd')->get(['id', 'kode_skpd', 'nama_skpd'])
            : collect();

        return view('livewire.import-data.tarikan-upload', [
            'rows' => $paginated,
            'skpds' => $skpds,
            'summary' => [
                'gaji' => $rows->where('jenis', 'Gaji')->sum('total'),
                'tukin' => $rows->where('jenis', 'Tukin')->sum('total'),
                'jumlah' => $rows->count(),
            ],
        ]);
    }
}
