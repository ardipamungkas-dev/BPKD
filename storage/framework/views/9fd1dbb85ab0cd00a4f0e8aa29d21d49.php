<div class="navbar retro-navbar gap-2">
    <div class="flex-none">
        <label for="sidebar" class="btn btn-square btn-ghost drawer-button retro-nav-control lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </label>
    </div>
    
    <div class="flex-1 flex flex-col">
        <h1 class="text-xs font-bold text-base-content/90"><?php echo e(config('app.name', 'SIADIK')); ?></h1>
        <h5 class="text-[10px] font-semibold hidden lg:block text-base-content/50">Kota Sukabumi</h5>
    </div>

    <div class="flex-none flex items-center gap-2.5">
        <div class="wib-clock hidden items-center gap-2 rounded-full border px-2.5 py-1.5 shadow-sm sm:flex" title="Waktu Indonesia Barat">
            <div class="wib-emblem"><span>⚡</span></div>
            <div class="leading-none">
                <div class="flex items-center gap-2"><span class="wib-kicker">OPERATION TIME</span><span class="wib-status"></span></div>
                <div id="wib-time" class="wib-time">00:00:00</div>
                <div class="wib-date">WEST INDONESIA TIME</div>
            </div>
        </div>
        <div class="wib-calendar hidden sm:grid" aria-label="Tanggal WIB">
            <span id="wib-day" class="wib-calendar-day">00</span>
            <span id="wib-month" class="wib-calendar-month">---</span>
            <span id="wib-year" class="wib-calendar-year">0000</span>
        </div>

        
        <button onclick="toggleTheme()" class="btn btn-ghost btn-circle retro-nav-control relative overflow-hidden group border border-base-content/10">
            
            <svg id="sun-icon" class="w-5 h-5 fill-yellow-500 transition-all duration-500 transform scale-100 rotate-0 shadow-yellow-500/50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z" />
            </svg>
            
            <svg id="moon-icon" class="w-5 h-5 fill-indigo-400 absolute transition-all duration-500 transform scale-0 -rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z" />
            </svg>
        </button>

        
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle retro-nav-control retro-notification-trigger">
                <div class="indicator">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-base-content/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()): ?>
                        <?php
                            $indicatorUser = auth()->user();
                            $indicatorQuery = $indicatorUser->unreadNotifications();
                            if (! $indicatorUser->hasAnyRole(['MeGGi', 'Administrator'])) {
                                $indicatorQuery->where('data->id_skpd', (int) $indicatorUser->id_skpd);
                            }
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($indicatorQuery->exists()): ?>
                            <span class="badge badge-xs badge-error indicator-item"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            
            
            <div tabindex="0" class="mt-3 z-[60] dropdown-content card retro-notification w-88 sm:w-96 bg-base-100 text-base-content shadow-2xl border border-base-300 overflow-hidden">
                <div class="card-body p-5 gap-4">
                    
                    
                    <div class="flex items-center justify-between pb-3 border-b border-base-300">
                        <h2 class="retro-nav-heading text-base font-bold text-base-content tracking-tight">Notification</h2>
                        <?php
                            $navbarUser = auth()->user();
                            $navbarQuery = $navbarUser?->unreadNotifications()->latest();
                            if ($navbarUser && ! $navbarUser->hasAnyRole(['MeGGi', 'Administrator'])) {
                                $navbarQuery->where('data->id_skpd', (int) $navbarUser->id_skpd);
                            }
                            $unreadCount = $navbarQuery ? (clone $navbarQuery)->count() : 0;
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                            <span class="px-2.5 py-1 text-xs font-semibold text-primary-content bg-primary rounded-full">
                                <?php echo e($unreadCount); ?> new
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="max-h-80 overflow-y-auto space-y-3.5 pr-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $navbarQuery?->limit(5)->get() ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="retro-notification-item flex items-start gap-3.5 group cursor-pointer hover:bg-base-200 p-2 transition-all">
                                    
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 rounded-full bg-primary/15 text-primary flex items-center justify-center font-bold text-sm shadow-inner">
                                            <?php echo e(strtoupper(substr($notification->data['pesan'] ?? 'S', 0, 1))); ?>

                                        </div>
                                    </div>
                                    
                                    
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-semibold text-base-content leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                            <?php echo e($notification->data['pesan']); ?>

                                        </p>
                                        <p class="text-[11px] text-base-content/60 mt-0.5 font-medium">
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="py-10 text-center text-xs text-base-content/60 italic">
                                    Tidak ada notifikasi baru
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div class="pt-2 border-t border-base-300">
                        <a href="<?php echo e(route('notifications.index')); ?>" wire:navigate class="w-full py-2.5 px-4 bg-neutral hover:bg-neutral/80 text-neutral-content text-xs font-semibold rounded-xl shadow-md transition-all active:scale-[0.98] text-center block">
                            See All Notifications
                        </a>
                    </div>

                </div>
            </div>
        </div>
        

        <button class="btn btn-square btn-ghost text-base-content/60">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path>
            </svg>
        </button>
    </div>
</div>

<script>
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        updateThemeIcons(newTheme);
        // Rebuild dashboard charts so their labels and colors follow the new theme.
        if (typeof window.initDashboardCharts === 'function') {
            requestAnimationFrame(() => window.initDashboardCharts());
        }
    }

    function updateThemeIcons(theme) {
        const sun = document.getElementById('sun-icon');
        const moon = document.getElementById('moon-icon');

        if (!sun || !moon) return;

        if (theme === 'dark') {
            sun.classList.replace('scale-100', 'scale-0');
            sun.classList.add('rotate-90');
            moon.classList.replace('scale-0', 'scale-100');
            moon.classList.remove('-rotate-90');
        } else {
            sun.classList.replace('scale-0', 'scale-100');
            sun.classList.remove('rotate-90');
            moon.classList.replace('scale-100', 'scale-0');
            moon.classList.add('-rotate-90');
        }
    }

    function updateWibClock() {
        const now = new Date();
        const time = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(now);
        const timeEl = document.getElementById('wib-time');
        const parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Asia/Jakarta', day: '2-digit', month: 'short', year: 'numeric'
        }).formatToParts(now);
        const part = (type) => parts.find((item) => item.type === type)?.value || '';
        if (timeEl) timeEl.textContent = time;
        const dayEl = document.getElementById('wib-day');
        const monthEl = document.getElementById('wib-month');
        const yearEl = document.getElementById('wib-year');
        if (dayEl) dayEl.textContent = part('day');
        if (monthEl) monthEl.textContent = part('month').toUpperCase();
        if (yearEl) yearEl.textContent = part('year');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        document.documentElement.setAttribute('data-theme-ready', 'true');
        updateThemeIcons(savedTheme);
        updateWibClock();
        setInterval(updateWibClock, 1000);
    });
</script><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>