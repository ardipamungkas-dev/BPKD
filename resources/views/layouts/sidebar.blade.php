<div class="retro-sidebar flex flex-col min-h-screen bg-base-200 w-72 lg:w-72 px-2 pt-0 pb-3">
    <div
        class="retro-sidebar-brand w-full flex items-center lg:items-start justify-between lg:gap-2 pl-3 pr-1 lg:pr-3 pt-3 pb-3 border-b-1 border-slate-300">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-start gap-x-4 cursor-pointer">
            <img src="{{ asset('img/logo.png') }}" class="retro-logo max-h-12 lg:max-h-16 border border-slate-300 rounded-lg"
                alt="{{ env('APP_NAME', 'Laravel') }}">
        </a>

        <div
            class="flex-auto flex flex-col items-center lg:items-start justify-center gap-0.5 lg:ps-2 text-center lg:text-start">
            <h1 class="text-xs lg:text-sm">{{ config('app.name') }}</h1>
            <h2 class="text-[10px] underline underline-offset-4">Kota Sukabumi</h2>
        </div>

        <label for="sidebar" class="btn btn-square btn-ghost drawer-button lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                class="inline-block h-5 w-5 stroke-current">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </label>
    </div>

    <ul class="menu retro-menu text-base-content w-full gap-1">
        <li>
            <a href="{{ route('dashboard') }}" wire:current="menu-active" wire:navigate>
                Dashboard
            </a>
        </li>
        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('master-data/*') ? 'open' : '' }}>
                    <summary class="{{ request()->is('master-data/*') ? 'bg-neutral text-white' : '' }}">
                        Master Data
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('skpd.index') }}" wire:current="menu-active" wire:navigate>
                                Data Skpd
                            </a>
                        </li>
                        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
                            <li>
                                <a href="{{ route('pengguna.index') }}" wire:current="menu-active" wire:navigate>
                                    Akun Pengguna
                                </a>
                            </li>
                        @endif
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('import-data/*') ? 'open' : '' }}>
                    <summary class="{{ request()->is('import-data/*') ? 'bg-neutral text-white' : '' }}">
                        Import Data
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('import-data.rekap') }}" wire:current="menu-active" wire:navigate>
                                Rekapitulasi Gaji & Tukin
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gaji.index') }}" wire:current="menu-active" wire:navigate>
                                Import Data Gaji
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tukin.index') }}" wire:current="menu-active" wire:navigate>
                                Import Data Tukin
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasRole('Operator') && auth()->user()->id_skpd && auth()->user()->skpd)
            <li>
                <details {{ request()->is('import-data/*') ? 'open' : '' }}>
                    <summary class="{{ request()->is('import-data/*') ? 'bg-neutral text-white' : '' }}">
                        Import Data
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('gaji.skpd', ['uuid' => auth()->user()->skpd->uuid]) }}" wire:current="menu-active" wire:navigate>
                                Import Data Gaji
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tukin.skpd', ['uuid' => auth()->user()->skpd->uuid]) }}" wire:current="menu-active" wire:navigate>
                                Import Data Tukin
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('import-data.rekap') }}" wire:current="menu-active" wire:navigate>
                                Rekapitulasi Gaji & Tukin
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('import-data.tarikan-upload') }}" wire:current="menu-active" wire:navigate>
                                Tarikan Data Hasil Upload
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Operator']))
            <li>
                <details {{ request()->is(['pencairan', 'pencairan/*']) ? 'open' : '' }}>
                    <summary class="{{ request()->is(['pencairan', 'pencairan/*']) ? 'bg-neutral text-white' : '' }}">
                        Pengajuan Pencairan
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('pencairan.index') }}" wire:navigate>
                                Daftar Pengajuan
                            </a>
                        </li>
                        <li>
                            <details {{ request()->is(['pencairan/formulir', 'pencairan/formulir/*']) ? 'open' : '' }}>
                                <summary
                                    class="{{ request()->is(['pencairan/formulir', 'pencairan/formulir/*']) ? 'bg-neutral text-white' : '' }}">
                                    Formulir Pengajuan
                                </summary>
                                <ul class="mt-1">
                                    <li>
                                        <a href="{{ route('pencairan.create') }}" wire:navigate>
                                            Semua Daftar Formulir
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.barjas-kontrak') }}" wire:navigate>
                                            LS Belanja Barang dan Jasa - Kontrak
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.barjas-non-kontrak') }}" wire:navigate>
                                            LS Belanja Barang dan Jasa - Non Kontrak
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.hibah-bansos') }}" wire:navigate>
                                            LS Hibah dan Bansos
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.tambah-uang') }}" wire:navigate>
                                            Tambah Uang (TU)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.tunjangan-kinerja') }}" wire:navigate>
                                            Tunjangan Kinerja (TUKIN)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.gaji-jkk-jkm-bpjs') }}" wire:navigate>
                                            Gaji / JKK / JKM / BPJS
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pencairan.up-gu') }}" wire:navigate>
                                            Uang Persediaan (UP) / Ganti Uang (GU)
                                        </a>
                                    </li>
                                </ul>
                            </details>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Verifikator', 'Verifikator2']))
<li>
    <details {{ request()->is(['verifikasi*', 'verifikasi-2*']) ? 'open' : '' }}>
        <summary class="{{ request()->is(['verifikasi*', 'verifikasi-2*']) ? 'bg-neutral text-white' : '' }}">
            Verifikasi Permohonan
        </summary>
        <ul class="mt-1">
            <!-- Menu Verifikator 1 (Tampil untuk semua role kecuali mungkin V2 jika mau dipisah) -->
            @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Verifikator']))
            <li>
                <a href="{{ route('verifikasi.index') }}" wire:navigate class="{{ request()->routeIs('verifikasi.*') ? 'active' : '' }}">
                    Daftar Permohonan V1
                </a>
            </li>
            @endif

            <!-- Menu Verifikator 2 -->
            @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Verifikator2']))
            <li>
                <a href="{{ route('verifikasi2.index') }}" wire:navigate class="{{ request()->routeIs('verifikasi2.*') ? 'active' : '' }}">
                    Daftar Permohonan V2
                </a>
            </li>
            @endif
        </ul>
    </details>
</li>
@endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Validator']))
            <li>
                <details {{ request()->is(['validasi', 'validasi/*']) ? 'open' : '' }}>
                    <summary class="{{ request()->is(['validasi', 'validasi/*']) ? 'bg-neutral text-white' : '' }}">
                        Validasi Permohonan
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('validasi.index') }}" wire:navigate>
                                Daftar Permohonan
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator', 'Validator', 'Operator']))
            <li>
                <details {{ request()->is('laporan/*', 'laporan') ? 'open' : '' }}>
                    <summary class="{{ request()->is('laporan/*', 'laporan') ? 'bg-neutral text-white' : '' }}">
                        Laporan Siadik
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('laporan.index') }}" wire:current="menu-active" wire:navigate>
                                Laporan Data Pencairan
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif
            <div class="my-2 border-t border-gray-300 dark:border-gray-700"></div>
        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('kategori/*', 'kategori') ? 'open' : '' }}>
                    <summary class="{{ request()->is('kategori/*', 'kategori') ? 'bg-neutral text-white' : '' }}">
                       Data Kategori
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('monet.kategori') }}" wire:current="menu-active" wire:navigate>
                               Input Data Kategori
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('dataM/*', 'dataM') ? 'open' : '' }}>
                    <summary class="{{ request()->is('dataM/*', 'dataM') ? 'bg-neutral text-white' : '' }}">
                       Data Uang Masuk
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('monet.uangmasuk') }}" wire:current="menu-active" wire:navigate>
                                Input Data Uang Masuk
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('dataK/*', 'dataK') ? 'open' : '' }}>
                    <summary class="{{ request()->is('dataK/*', 'dataK') ? 'bg-neutral text-white' : '' }}">
                      Data Uang Keluar
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('monet.uangkeluar') }}" wire:current="menu-active" wire:navigate>
                                Input Data Uang Keluar
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

        @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('record/*', 'record') ? 'open' : '' }}>
                    <summary class="{{ request()->is('record/*', 'record') ? 'bg-neutral text-white' : '' }}">
                      Data Record STS
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('monet.sts') }}" wire:current="menu-active" wire:navigate>
                                Input Data Record STS
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif

         @if (auth()->user()->hasAnyRole(['MeGGi', 'Administrator']))
            <li>
                <details {{ request()->is('laporan2/*', 'laporan2') ? 'open' : '' }}>
                    <summary class="{{ request()->is('laporan2/*', 'laporan2') ? 'bg-neutral text-white' : '' }}">
                        Laporan Simonet
                    </summary>
                    <ul class="mt-1">
                        <li>
                            <a href="{{ route('monet.laporan') }}" wire:current="menu-active" wire:navigate>
                                Input Data Laporan
                            </a>
                        </li>
                    </ul>
                </details>
            </li>
        @endif
    </ul>

    <div class="border-t border-slate-300 p-3 mt-auto flex flex-col gap-2">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}" alt="avatar"
                class="w-10 h-10 rounded-full border border-slate-300" />

            <div class="flex flex-col">
                <span class="font-semibold text-sm">{{ auth()->user()->name }}</span>
                <span class="text-xs text-slate-500">{{ auth()->user()->email }}</span>
            </div>
        </div>
        <div class="mt-2">
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-neutral shadow-md w-full">Logout</button>
            </form>
        </div>
    </div>
</div>
