@extends('layouts.base')

@section('content')
    <div class="retro-login flex min-h-svh flex-col items-center justify-center p-6 md:p-10 ">
        <div class="retro-login-stars retro-login-stars-one"></div>
        <div class="retro-login-stars retro-login-stars-two"></div>
        <div class="retro-login-stars retro-login-stars-three"></div>
        <div class="retro-login-orbit retro-login-orbit-one"><img src="{{ asset('img/earth-planet.jpg') }}" class="retro-planet retro-planet-earth" alt=""></div>
        <div class="retro-login-orbit retro-login-orbit-two"><span class="retro-planet retro-planet-blue" aria-hidden="true"></span></div>
        <div class="retro-login-scanline"></div>
        <div class="w-full max-w-sm md:max-w-3xl">
            <div class="flex flex-col gap-6">
                <div class="retro-login-card card overflow-hidden grid p-0 md:grid-cols-2 dashboard-reveal dashboard-pop-in">
                    <div class="retro-login-panel lg:min-h-[70vh] flex items-center justify-center pt-6 pb-6 dashboard-reveal">
                        <div class="retro-form-grid"></div>
                        <div class="retro-form-orbit retro-form-orbit-one"><span class="retro-planet retro-planet-gold" aria-hidden="true"></span></div>
                        <div class="retro-form-orbit retro-form-orbit-two"><span class="retro-planet retro-planet-blue" aria-hidden="true"></span></div>
                        <div class="retro-form-scanline"></div>
                        <div class="w-full grid grid-cols-1 items-center justify-center gap-2 px-6 md:px-8 animate-side-sync retro-form-content">
                            <div class="w-full grid grid-cols-1 items-center text-center gap-1 ">
                                <div class="retro-login-status"><span class="retro-status-dot"></span> SYSTEM ONLINE <span class="retro-status-code">AUTH // 01</span></div>
                                <span class="retro-login-kicker">SIADIK // SECURE ACCESS</span>
                                <h1 class="retro-login-title">
                                    {{ config('app.name') ?? 'SIADIK' }}
                                </h1>
                                <p class="retro-login-subtitle">
                                    Ruang kendali administrasi keuangan Kota Sukabumi.
                                </p>
                                <hr class="w-full mt-2 border-t-1" />
                            </div>

                            <form action="{{ route('login') }}" method="POST" class="retro-login-form">
                                @csrf

                                <div class="retro-form-heading">ACCESS TERMINAL <span>INPUT REQUIRED</span></div>
                                <div class="flex flex-col gap-2 py-2">
                                    <div class="w-full flex flex-col gap-2">
                                        <label for="email" class="retro-login-label">IDENTITAS PENGGUNA</label>
                                        <div class="relative">
                                            <input type="text" id="email" name="email" value="{{ old('email') }}"
                                                placeholder="Masukkan email atau username" required aria-describedby="email-helper"
                                                class="input retro-login-input @error('email') input-error @enderror">

                                            @error('email')
                                                <div
                                                    class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="12" y1="8" x2="12" y2="12">
                                                        </line>
                                                        <line x1="12" y1="16" x2="12.01" y2="16">
                                                        </line>
                                                    </svg>
                                                </div>
                                            @enderror
                                        </div>

                                        @error('email')
                                            <p class="text-xs text-red-600" id="email-helper">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="w-full flex flex-col gap-2">
                                        <label for="password" class="retro-login-label">KATA SANDI</label>
                                        <div class="relative">
                                            <input type="password" id="password" name="password"
                                                value="{{ old('password') }}" placeholder="Masukkan kata sandi" required
                                                aria-describedby="password-helper"
                                                class="input retro-login-input @error('password') input-error @enderror">

                                            @error('password')
                                                <div
                                                    class="absolute inset-y-0 end-0 flex items-center pointer-events-none pe-3">
                                                    <svg class="shrink-0 size-4 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="12" y1="8" x2="12" y2="12">
                                                        </line>
                                                        <line x1="12" y1="16" x2="12.01" y2="16">
                                                        </line>
                                                    </svg>
                                                </div>
                                            @enderror
                                        </div>

                                        @error('password')
                                            <p class="text-xs text-red-600" id="password-helper">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <hr class="retro-form-divider w-full border-t-1 my-2">

                                    <button type="submit" class="retro-login-submit btn w-full">
                                        MASUK KE SISTEM
                                    </button>
                                    <div class="retro-login-footnote">
                                        <span>ENCRYPTED SESSION</span>
                                        <span>SIADIK / 2026</span>
                                    </div>
                                </div>
                            </form>

                            {{-- <a href="{{ route('main') }}">
                                <div class="divider text-xs font-semibold text-slate-600 my-1">
                                    Kembali Ke Halaman Utama
                                </div>
                            </a> --}}
                        </div>
                    </div>
                    <div class="retro-login-banner relative hidden md:block">
                        <img src="/img/login-banner.jpg" alt="Image"
                            class="absolute inset-0 h-full w-full object-cover animate-logo-sync" />
                        <div class="retro-login-banner-overlay"></div>
                        <div class="retro-login-banner-label">SIADIK // SECURE ACCESS</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@if ($errors->any())
    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: @js($errors->first()),
                    confirmButtonText: 'Mengerti',
                });
            });
        </script>
    @endpush
@endif
