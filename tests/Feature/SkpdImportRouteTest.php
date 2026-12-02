<?php

use App\Models\Skpd;
use App\Models\User;

test('operator can open skpd import page', function () {
    $skpd = Skpd::create([
        'uuid' => (string) str()->uuid(),
        'kode_skpd' => '999',
        'nama_skpd' => 'SKPD Uji Coba',
        'kode_kelompok_skpd' => null,
        'nama_kelompok_skpd' => null,
        'tingkat' => 1,
    ]);

    $user = User::factory()->create([
        'id_skpd' => $skpd->id,
        'id_creator' => 1,
        'nama_creator' => 'Test Creator',
    ]);

    $this->actingAs($user)
        ->withoutMiddleware()
        ->get(route('skpd.import', ['uuid' => $skpd->uuid]))
        ->assertOk();
});

test('rekapitulasi component no longer exposes alamat filter', function () {
    $component = new \App\Livewire\ImportData\Rekap();

    expect(property_exists($component, 'alamat'))->toBeFalse();
});

test('rekapitulasi reset filters clears month and filter state', function () {
    $component = new \App\Livewire\ImportData\Rekap();
    $component->jenis = 'gaji';
    $component->tahun = '2025';
    $component->modeBulan = 'satu';
    $component->bulan = '6';
    $component->bulanMulai = '2';
    $component->bulanAkhir = '9';
    $component->nama = 'Budi';
    $component->nip = '123';
    $component->skpdId = '99';

    $component->resetFilters();

    expect($component->jenis)->toBe('semua')
        ->and($component->tahun)->toBe('')
        ->and($component->modeBulan)->toBe('rentang')
        ->and($component->bulan)->toBe('')
        ->and($component->bulanMulai)->toBe('')
        ->and($component->bulanAkhir)->toBe('')
        ->and($component->nama)->toBe('')
        ->and($component->nip)->toBe('');
});
