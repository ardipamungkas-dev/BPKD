<!DOCTYPE html>
<html lang="en" data-theme="light" data-theme-ready="false">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', config('app.name', 'Laravel')); ?></title>
    <script>
        (() => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light' || savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        })();
    </script>
    <link class="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
    <link class="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('favicon-32x32.png')); ?>">
    <link class="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('favicon-16x16.png')); ?>">
    <link class="manifest" href="<?php echo e(asset('site.webmanifest')); ?>">
    <link class="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo $__env->make('layouts.css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('css'); ?>
    <?php echo $__env->yieldPushContent('css'); ?>
</head>

<body class="font-sans antialiased min-h-screen flex flex-col text-base-content">
    <div id="page-loading-bar" aria-hidden="true"></div>
    
    <main class="w-full">
        <?php echo $__env->yieldContent('content'); ?>
        <?php echo e($slot ?? ''); ?>

    </main>

    <dialog id="import-result-modal" class="modal">
        <div class="modal-box text-center">
            <div id="import-result-icon" class="mb-3 text-5xl text-success">✓</div>
            <h3 id="import-result-title" class="text-xl font-bold">Berhasil</h3>
            <p id="import-result-message" class="py-4"></p>
            <div class="modal-action justify-center">
                <form method="dialog"><button class="btn btn-success">Mengerti</button></form>
            </div>
        </div>
    </dialog>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>


    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('app-popup', (event) => {
                const payload = Array.isArray(event) ? event[0] : event;
                Swal.fire({
                    icon: payload?.type || 'error',
                    title: payload?.type === 'success' ? 'Berhasil' : 'Terjadi Kesalahan',
                    text: payload?.message || 'Proses selesai.',
                    confirmButtonText: 'Mengerti'
                });
            });
            Livewire.on('toast', (event) => {
                Swal.close();
                if (event.toast === false) {
                    const modal = document.getElementById('import-result-modal');
                    const success = event.type === 'success';
                    document.getElementById('import-result-icon').textContent = success ? '✓' : '!';
                    document.getElementById('import-result-icon').className = `mb-3 text-5xl ${success ? 'text-success' : 'text-error'}`;
                    document.getElementById('import-result-title').textContent = success ? 'Berhasil' : 'Terjadi Kesalahan';
                    document.getElementById('import-result-message').textContent = event.message || 'Proses selesai.';
                    modal?.showModal();
                    return;
                }
                const toastDuration = 3000;
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: event.type || 'error',
                    title: event.message || 'Terjadi kesalahan.',
                    showConfirmButton: false,
                    timer: undefined,
                    timerProgressBar: false,
                    customClass: { popup: 'app-toast-popup' },
                    showClass: { popup: 'swal2-show' },
                    hideClass: { popup: 'swal2-hide' },
                });
                window.__toastCloseTimer = setTimeout(() => {
                    Swal.close();
                    setTimeout(() => {
                        document.querySelectorAll('.swal2-container').forEach((element) => element.remove());
                        document.body.classList.remove('swal2-shown', 'swal2-height-auto');
                    }, 300);
                }, toastDuration);
            });

            Livewire.hook('request', ({ fail }) => {
                fail(({ status } = {}) => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: status === 419 ? 'Sesi berakhir. Silakan muat ulang halaman.' : 'Permintaan gagal diproses. Silakan coba lagi.',
                        confirmButtonText: 'Mengerti',
                        allowOutsideClick: true,
                        allowEscapeKey: true,
                    });
                });
            });
        });
    </script>

    
    <script>
        document.addEventListener('pointerdown', (event) => {
            if (event.target.closest('.retro-login')) return;
            const target = event.target.closest('button, a, [role="button"], summary');
            const dashboardCard = event.target.closest('.dashboard-reveal');
            if (dashboardCard) {
                dashboardCard.classList.remove('dashboard-popped');
                void dashboardCard.offsetWidth;
                dashboardCard.classList.add('dashboard-popped');
                setTimeout(() => dashboardCard.classList.remove('dashboard-popped'), 430);
            }
            if (!target || target.disabled) return;
            target.classList.add('ui-clicked');
            setTimeout(() => target.classList.remove('ui-clicked'), 320);
        });

        const loader = document.getElementById('page-loading-bar');

        // 1. Fungsi Menampilkan Loader
        function showLoading() {
            if (loader) {
            clearTimeout(window.loaderTimer);
                loader.classList.remove('is-complete');
                loader.classList.add('is-loading');
                loader.style.opacity = '1';
            }
        }

        // 2. Fungsi Mematikan Loader
        function hideLoading() {
            if (loader) {
                window.loaderTimer = setTimeout(() => {
                    loader.classList.remove('is-loading');
                    loader.classList.add('is-complete');
                    loader.style.opacity = '0';
                    loader.style.pointerEvents = 'none';
                }, 400); // Delay sedikit agar perpindahan terasa halus
            }
        }

        // Jalankan fungsi matikan loader saat halaman pertama kali selesai dimuat
        window.addEventListener('load', hideLoading);

        // Integrasi dengan Lifecycle Livewire v3 (PENTING AGAR NAVIGASI & PAGINATION AMAN)
        document.addEventListener('livewire:init', () => {
            
            // Saat user klik menu link SPA (wire:navigate) atau pagination request dimulai
            Livewire.hook('request', ({ respond, succeed, fail }) => {
                showLoading();

                // Matikan kembali loader ketika request server telah selesai/merespon
                respond(hideLoading);
                fail(hideLoading);
            });

            // Antisipasi jika menggunakan navigasi halaman penuh via Livewire
            document.addEventListener('livewire:navigating', () => {
                showLoading();
            });

            document.addEventListener('livewire:navigated', () => {
                hideLoading();
                // Halaman login memakai navigasi browser biasa dan tidak menampilkan overlay loader.
                if (typeof window.initDashboardCharts === 'function' && document.getElementById('lineChart')) {
                    window.initDashboardCharts();
                }
            });
        });

        // Form login tidak memakai overlay agar pengguna tetap melihat form saat proses login.
    </script>

    <?php echo $__env->yieldContent('js'); ?>
    <?php echo $__env->yieldPushContent('js'); ?>
</body>
</html><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/layouts/base.blade.php ENDPATH**/ ?>