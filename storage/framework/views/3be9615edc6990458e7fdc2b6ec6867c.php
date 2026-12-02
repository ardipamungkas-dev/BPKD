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
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo $__env->make('layouts.css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="font-sans antialiased min-h-screen flex flex-col text-base-content">
    <dialog id="import-result-modal" class="modal">
        <div class="modal-box text-center">
            <div id="import-result-icon" class="mb-3 text-5xl text-success">✓</div>
            <h3 id="import-result-title" class="text-xl font-bold">Berhasil</h3>
            <p id="import-result-message" class="py-4"></p>
            <div class="modal-action justify-center"><form method="dialog"><button class="btn btn-success">Mengerti</button></form></div>
        </div>
    </dialog>
    <div id="page-loading-bar" aria-hidden="true"></div>
    
    <main class="w-full" id="main-content">
        <div class="drawer lg:drawer-open">
            <input id="sidebar" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content relative w-full h-screen max-h-screen overflow-y-auto flex flex-col bg-base-200">
                <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="w-full flex-1 px-6 py-4">
                    <?php echo $__env->yieldContent('content'); ?>
                    <?php echo e($slot ?? ''); ?>

                </div>
            </div>
            <div class="drawer-side border-r border-slate-200" style="z-index: 100;">
                <label for="sidebar" class="drawer-overlay"></label>
                <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </div>
    </main>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
        const pageLoadingBar = document.getElementById('page-loading-bar');
        const applySavedTheme = () => {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light' || savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', savedTheme);
                document.documentElement.setAttribute('data-theme-ready', 'true');
                if (typeof updateThemeIcons === 'function') updateThemeIcons(savedTheme);
            }
        };
        applySavedTheme();
        document.addEventListener('livewire:navigating', applySavedTheme);
        document.addEventListener('livewire:navigated', applySavedTheme);
        const startPageLoading = () => pageLoadingBar?.classList.add('is-loading');
        const finishPageLoading = () => { pageLoadingBar?.classList.remove('is-loading'); pageLoadingBar?.classList.add('is-complete'); };
        document.addEventListener('livewire:navigating', startPageLoading);
        document.addEventListener('livewire:navigated', finishPageLoading);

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

        const showImportPopup = (event) => {
            const payload = event?.detail ?? (Array.isArray(event) ? event[0] : event);
                const modal = document.getElementById('import-result-modal');
                const success = payload?.type === 'success';
                const message = payload?.message || 'Proses selesai.';
                const subject = /tukin/i.test(message) ? 'Tukin' : (/gaji/i.test(message) ? 'Gaji' : 'Import Data');
                document.getElementById('import-result-icon').textContent = success ? '✓' : '!';
                document.getElementById('import-result-icon').className = `mb-3 text-5xl ${success ? 'text-success' : 'text-error'}`;
                document.getElementById('import-result-title').textContent = success ? `Import ${subject} Berhasil` : `Import ${subject} Gagal`;
                document.getElementById('import-result-message').textContent = message;
                if (modal && !modal.open) modal.showModal();
        };

        document.addEventListener('import-popup', showImportPopup);
        document.addEventListener('close-upload-gaji-modal', () => {
            document.getElementById('upload-gaji-modal')?.close();
        });
        document.addEventListener('close-upload-tukin-modal', () => {
            document.getElementById('upload-tukin-modal')?.close();
        });
        const registerImportPopup = () => {
            if (!window.Livewire || window.__importPopupRegistered) return;
            window.__importPopupRegistered = true;
            Livewire.on('import-popup', showImportPopup);
            Livewire.on('close-upload-gaji-modal', () => document.getElementById('upload-gaji-modal')?.close());
            Livewire.on('close-upload-tukin-modal', () => document.getElementById('upload-tukin-modal')?.close());
        };

        const registerAppPopup = () => {
            if (!window.Livewire || window.__appPopupRegistered) return;
            window.__appPopupRegistered = true;
            Livewire.on('app-popup', (event) => {
                const payload = Array.isArray(event) ? event[0] : event;
                Swal.fire({
                    icon: payload?.type || 'error',
                    title: payload?.type === 'success' ? 'Berhasil' : 'Terjadi Kesalahan',
                    text: payload?.message || 'Proses selesai.',
                    confirmButtonText: 'Mengerti'
                });
            });
        };
        document.addEventListener('livewire:init', () => {
            registerImportPopup();
            registerAppPopup();
            Livewire.hook('request', ({ respond, fail }) {
                startPageLoading();
                respond(() => finishPageLoading());
                fail(({ status } = {}) => {
                    finishPageLoading();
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
            Livewire.on('toast', (event) => {
                Swal.close();
                if (event.toast === false) {
                    Swal.fire({
                        icon: event.type || 'success',
                        title: event.type === 'success' ? 'Berhasil' : 'Terjadi Kesalahan',
                        text: event.message || 'Proses selesai.',
                        confirmButtonText: 'Mengerti',
                    });
                    return;
                }
                const toastDuration = 2500;
                clearTimeout(window.__toastCloseTimer);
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
        });

        registerImportPopup();
        registerAppPopup();

        document.addEventListener('livewire:navigated', () => {
            if (typeof window.initDashboardCharts === 'function' && document.getElementById('lineChart')) {
                window.initDashboardCharts();
            }
        });
    </script>
</body>
</html><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/layouts/master.blade.php ENDPATH**/ ?>