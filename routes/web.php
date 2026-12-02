<?php

    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\DummyController;
    use App\Http\Controllers\LaporanController;
    use App\Http\Controllers\MainController;
    use App\Http\Controllers\PrintController;
    use App\Http\Controllers\StreamDocumentController;
    // Import Controller untuk pengelolaan Si Monet
    use App\Livewire\Monet\KategoriForm;
    use App\Livewire\Monet\Laporan;
    use App\Livewire\Monet\UangKeluar;
    use App\Livewire\Monet\UangMasuk;
    use App\Livewire\Monet\SubkategoriForm;
    use App\Livewire\Monet\TbStsForm;
    use App\Livewire\Monet\TransaksiForm;

    use App\Livewire\Dummy;
    use App\Livewire\Monet\UangMasukForm;
    use App\Livewire\Pencairan\BarjasKontrak;
    use App\Livewire\Pencairan\BarjasNonKontrak;
    use App\Livewire\Pencairan\DaftarFormulir;
    use App\Livewire\Pencairan\GajiJkkJkmBpjs;
    use App\Livewire\Pencairan\HibahBansos;
    use App\Livewire\Pencairan\MainDetail as PencairanMainDetail;
    use App\Livewire\Pencairan\MainIndex as PencairanMainIndex;
    use App\Livewire\Pencairan\TambahUang;
    use App\Livewire\Pencairan\TunjanganKinerja;
    use App\Livewire\Pencairan\UpGu;
    use App\Livewire\Pengguna\MainIndex as PenggunaMainIndex;
    use App\Livewire\Skpd\ImportData as SkpdImportData;
    use App\Livewire\Skpd\MainIndex as SkpdMainIndex;
    use App\Livewire\Layout\NotificationsPage;
    use App\Livewire\Validasi\MainDetail as ValidasiMainDetail;
    use App\Livewire\Validasi\MainIndex as ValidasiMainIndex;
    use App\Livewire\Verifikasi\MainDetail as VerifikasiMainDetail;
    use App\Livewire\Verifikasi\MainIndex as VerifikasiMainIndex;
    use App\Livewire\Verifikasi2\MainIndex as Verifikasi2MainIndex;
use App\Livewire\Verifikasi2\MainDetail as Verifikasi2MainDetail;
    use App\Livewire\ImportGaji\SkpdDetail as ImportGajiDetail;
    use App\Livewire\ImportGaji\SkpdList as ImportGajiIndex;
    use App\Livewire\ImportData\Rekap as ImportDataRekap;
    use App\Livewire\ImportData\TarikanUpload;
    use App\Http\Controllers\RekapDataController;
    use App\Livewire\ImportTukin\SkpdDetail as ImportTukinDetail;
    use App\Livewire\ImportTukin\SkpdList as ImportTukinIndex;
    use App\Livewire\Laporan\MainIndex as LaporanMainIndex;
    use Illuminate\Support\Facades\Route;

    // Frontend
    Route::get('/', [MainController::class, 'main'])->name('main');

    // Auth Route
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth'])->group(function () {
        Route::get('/notifikasi', NotificationsPage::class)->name('notifications.index');
        Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard')->middleware(['role:MeGGi|Administrator|Operator|Verifikator|Verifikator2|Validator']);

        Route::prefix('master-data')->middleware(['role:MeGGi|Administrator|Operator'])->group(function () {
            Route::get('/data-skpd', SkpdMainIndex::class)->name('skpd.index');
            Route::get('/data-skpd/{uuid}/import', SkpdImportData::class)->name('skpd.import');
        });

        Route::prefix('master-data')->middleware(['role:MeGGi|Administrator'])->group(function () {
            Route::get('/data-pengguna', PenggunaMainIndex::class)->name('pengguna.index');
        });

        Route::prefix('import-data')->middleware(['role:MeGGi|Administrator|Operator'])->group(function () {
            Route::get('/data-gaji', ImportGajiIndex::class)->name('gaji.index');
            Route::get('/data-gaji/skpd/{uuid}', ImportGajiDetail::class)->name('gaji.skpd');
            Route::get('/data-tukin', ImportTukinIndex::class)->name('tukin.index');
            Route::get('/data-tukin/skpd/{uuid}', ImportTukinDetail::class)->name('tukin.skpd');
            Route::get('/tarikan-upload', TarikanUpload::class)->name('import-data.tarikan-upload');
        });

        Route::get('/import-data/rekap', ImportDataRekap::class)
            ->middleware(['role:MeGGi|Administrator|Operator'])
            ->name('import-data.rekap');
        Route::get('/import-data/rekap/export/{format}', [RekapDataController::class, 'export'])
            ->middleware(['role:MeGGi|Administrator|Operator'])
            ->name('import-data.rekap.export');
        Route::get('/import-data/rekap/bukti-potong/{jenis}', [RekapDataController::class, 'buktiPotong'])
            ->middleware(['role:MeGGi|Administrator|Operator'])
            ->name('import-data.rekap.bukti-potong');

        Route::prefix('pencairan')->middleware(['role:MeGGi|Administrator|Operator'])->name('pencairan.')->group(function () {
            Route::get('/', PencairanMainIndex::class)->name('index');
            Route::get('/formulir', DaftarFormulir::class)->name('create');

            Route::prefix('formulir')->group(function () {
                Route::prefix('/belanja-barang-dan-jasa-kontrak')->group(function () {
                    Route::get('/', BarjasKontrak::class)->name('barjas-kontrak');
                    Route::get('/{uuid}/ubah', BarjasKontrak::class)->name('barjas-kontrak.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('barjas-kontrak.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('barjas-kontrak.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('barjas-kontrak.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('barjas-kontrak.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/belanja-barang-dan-jasa-non-kontrak')->group(function () {
                    Route::get('/', BarjasNonKontrak::class)->name('barjas-non-kontrak');
                    Route::get('/{uuid}/ubah', BarjasNonKontrak::class)->name('barjas-non-kontrak.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('barjas-non-kontrak.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('barjas-non-kontrak.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('barjas-non-kontrak.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('barjas-non-kontrak.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/hibah-dan-bansos')->group(function () {
                    Route::get('/', HibahBansos::class)->name('hibah-bansos');
                    Route::get('/{uuid}/ubah', HibahBansos::class)->name('hibah-bansos.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('hibah-bansos.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('hibah-bansos.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('hibah-bansos.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('hibah-bansos.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/tambah-uang')->group(function () {
                    Route::get('/', TambahUang::class)->name('tambah-uang');
                    Route::get('/{uuid}/ubah', TambahUang::class)->name('tambah-uang.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('tambah-uang.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('tambah-uang.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('tambah-uang.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('tambah-uang.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/tunjangan-kinerja')->group(function () {
                    Route::get('/', TunjanganKinerja::class)->name('tunjangan-kinerja');
                    Route::get('/{uuid}/ubah', TunjanganKinerja::class)->name('tunjangan-kinerja.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('tunjangan-kinerja.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('tunjangan-kinerja.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('tunjangan-kinerja.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('tunjangan-kinerja.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/gaji-jkk-jkm-bpjs')->group(function () {
                    Route::get('/', GajiJkkJkmBpjs::class)->name('gaji-jkk-jkm-bpjs');
                    Route::get('/{uuid}/ubah', GajiJkkJkmBpjs::class)->name('gaji-jkk-jkm-bpjs.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('gaji-jkk-jkm-bpjs.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('gaji-jkk-jkm-bpjs.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('gaji-jkk-jkm-bpjs.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('gaji-jkk-jkm-bpjs.cetak-surat-tanggung-jawab-verifikasi');
                });

                Route::prefix('/up-gu')->group(function () {
                    Route::get('/', UpGu::class)->name('up-gu');
                    Route::get('/{uuid}/ubah', UpGu::class)->name('up-gu.edit');
                    Route::get('/{uuid}/detail', PencairanMainDetail::class)->name('up-gu.detail');
                    Route::get('/{uuid}/cetak-resume', [PrintController::class, 'cetakResumePengajuan'])->name('up-gu.cetak-resume');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-mutlak', [PrintController::class, 'cetakSuratTanggungJawabMutlak'])->name('up-gu.cetak-surat-tanggung-jawab-mutlak');
                    Route::get('/{uuid}/cetak-surat-tanggung-jawab-verifikasi', [PrintController::class, 'cetakSuratTanggungJawabVerifikasi'])->name('up-gu.cetak-surat-tanggung-jawab-verifikasi');
                });
            });
        });

        Route::get('penelitian-kelengkapan-dokumen/{uuid}', [PrintController::class, 'cetakPkd'])->name('cetak-pkd')->middleware(['role:MeGGi|Administrator|Operator|Verifikator|Validator']);

        Route::prefix('verifikasi')->middleware(['role:MeGGi|Administrator|Verifikator|Verifikator2'])->name('verifikasi.')->group(function () {
            Route::get('/', VerifikasiMainIndex::class)->name('index');
            Route::get('/{uuid}', VerifikasiMainDetail::class)->name('verify');
            Route::get('/{uuid}/detail', VerifikasiMainDetail::class)->name('detail');
        });

        Route::prefix('verifikasi-2')->middleware(['role:MeGGi|Administrator|Verifikator2'])->name('verifikasi2.')->group(function () {
    Route::get('/', Verifikasi2MainIndex::class)->name('index');
    Route::get('/{uuid}', Verifikasi2MainDetail::class)->name('verify');
    Route::get('/{uuid}/detail', Verifikasi2MainDetail::class)->name('detail');
});

        Route::prefix('validasi')->middleware(['role:MeGGi|Administrator|Validator'])->name('validasi.')->group(function () {
            Route::get('/', ValidasiMainIndex::class)->name('index');
            Route::get('/{uuid}', ValidasiMainDetail::class)->name('verify');
            Route::get('/{uuid}/detail', ValidasiMainDetail::class)->name('detail');
        });

        Route::prefix('laporan')->middleware(['role:MeGGi|Administrator|Validator|Operator'])->name('laporan.')->group(function () {
            Route::get('/', LaporanMainIndex::class)->name('index');
            Route::get('/cetak', [LaporanController::class, 'cetak'])->name('cetak');
        });

        // =========================================================================
        // BERIKUT ADALAH ROUTE TAMBAHAN UNTUK INPUT DATA SI MONET LEWAT SI ADIK
        // =========================================================================
        Route::prefix('monet')->middleware(['role:MeGGi|Administrator|Operator'])->name('monet.')->group(function () {
            Route::get('/kategori', KategoriForm::class)->name('kategori');
            Route::get('/uangkeluar', UangKeluar::class)->name('uangkeluar');
            Route::get('/uangmasuk', UangMasuk::class)->name('uangmasuk');
            Route::get('/laporan', Laporan::class)->name('laporan');
            Route::get('/sts', TbStsForm::class)->name('sts');
            Route::get('/transaksi', TransaksiForm::class)->name('transaksi');
        });
    });

    Route::middleware(['auth', 'role:MeGGi'])->group(function () {
        Route::get('/dummy', Dummy::class)->name('dummy');
        Route::get('/dummyy', [DummyController::class, 'dummy'])->name('dummyy');
    });
    
    Route::get('/notifikasi/baca-semua', function () {
    $user = auth()->user();
    $query = $user->unreadNotifications();
    if (! $user->hasAnyRole(['MeGGi', 'Administrator'])) {
        $query->where('data->id_skpd', (int) $user->id_skpd);
    }
    $query->get()->markAsRead();
    return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
})->name('notifikasi.read-all')->middleware('auth');

    // Public File
    Route::get('/public-file/{folder}/{filename}', [StreamDocumentController::class, 'getPublicFile'])->name('public-file.view');
    Route::post('/public-file/{folder}/{filename}', [StreamDocumentController::class, 'getPublicFile'])->name('public-file.download');

    // Private File
    Route::match(['get', 'post'], '/private-file/{folder}/{filename}', [StreamDocumentController::class, 'getPrivateFile'])
        ->name('private-file');