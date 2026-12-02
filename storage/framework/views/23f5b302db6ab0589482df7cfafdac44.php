<?php $__env->startSection('content'); ?>
<?php
    $welcomeRole = $welcomeRole ?? 'Pengguna';
    $welcomeName = $welcomeName ?? (auth()->user()?->name ?? 'Pengguna');
?>
<div class="dashboard-page dashboard-retro" style="padding: 1.5rem;">
    <div class="dashboard-welcome" aria-label="Pesan selamat datang">
        <div class="welcome-scanline"></div>
        <div class="welcome-orbit welcome-orbit-one"></div>
        <div class="welcome-orbit welcome-orbit-two"></div>
        <div class="welcome-copy">
            <span class="welcome-kicker">SIADIK // SYSTEM ONLINE</span>
            <h2>Selamat datang, <?php echo e($welcomeRole); ?> <?php echo e($welcomeName); ?></h2>
            <p>Semua data keuangan siap dipantau hari ini.</p>
        </div>
        <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="welcome-filter-wrap" aria-label="Filter periode dashboard">
            <label class="welcome-filter-label" for="dashboard-period">PERIODE</label>
            <select id="dashboard-period" name="filter" class="welcome-chip" onchange="this.form.submit()">
                <option value="semua" <?php echo e($filter == 'semua' ? 'selected' : ''); ?>>Semua Data</option>
                <option value="hari_ini" <?php echo e($filter == 'hari_ini' ? 'selected' : ''); ?>>Hari Ini</option>
                <option value="bulan_ini" <?php echo e($filter == 'bulan_ini' ? 'selected' : ''); ?>>Bulan Ini</option>
                <option value="tahun_ini" <?php echo e($filter == 'tahun_ini' ? 'selected' : ''); ?>>Tahun Ini</option>
            </select>
        </form>
    </div>
    <div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
    </div>
</div>
    
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
        <?php
            $cards = [
                ['t' => 'PAGU KESELURUHAN', 'v' => $totalPagu, 's' => 'Saldo Pagu', 'c' => '#203a73'],
                ['t' => 'SELURUH PEMASUKAN', 'v' => $totalPemasukan, 's' => 'Semua', 'c' => '#35b779'],
                ['t' => 'SALDO KESELURUHAN', 'v' => $saldoKeseluruhan, 's' => 'Saldo Nominal', 'c' => '#24a6b8'],
                ['t' => 'SELURUH PENGELUARAN', 'v' => $totalPengeluaran, 's' => 'Semua', 'c' => '#e5a82e']
            ];
        ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="dashboard-stat dashboard-summary-card dashboard-reveal dashboard-pop-in" style="--reveal-delay: <?php echo e($loop->index * 80); ?>ms; background: hsl(var(--b1)); padding: 1.25rem; border-radius: 0.5rem; border-left: 5px solid <?php echo e($c['c']); ?>; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <div style="font-size: 0.65rem; font-weight: 800; color: #858796;"><?php echo e($c['t']); ?></div>
            <div class="retro-card-value">Rp. <?php echo e(number_format($c['v'], 0, ',', '.')); ?></div>
            <div style="font-size: 0.75rem; color: #858796;"><?php echo e($c['s']); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div style="margin-top: 1.5rem; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1rem; font-weight: 800; margin-bottom: .75rem;">Informasi Import Data</h2>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = [
                ['title' => 'DATA GAJI', 'value' => $totalDataGaji, 'sub' => 'baris terimport', 'color' => '#203a73'],
                ['title' => 'DATA TUKIN', 'value' => $totalDataTukin, 'sub' => 'baris terimport', 'color' => '#35b779'],
                ['title' => 'NOMINAL GAJI', 'value' => $totalNominalGaji, 'sub' => 'total ditransfer', 'color' => '#24a6b8'],
                ['title' => 'NOMINAL TUKIN', 'value' => $totalNominalTukin, 'sub' => 'total ditransfer', 'color' => '#e5a82e'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $importCard): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="dashboard-summary-card dashboard-reveal dashboard-pop-in" style="--reveal-delay: <?php echo e($loop->index * 80); ?>ms; background: hsl(var(--b1)); padding: 1.1rem; border-radius: .5rem; border-top: 4px solid <?php echo e($importCard['color']); ?>; box-shadow: 0 3px 8px rgba(0,0,0,.08);">
                    <div class="retro-card-label"><?php echo e($importCard['title']); ?></div>
                    <div class="retro-card-value">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains($importCard['title'], 'NOMINAL')): ?> Rp. <?php echo e(number_format($importCard['value'], 0, ',', '.')); ?> <?php else: ?> <?php echo e(number_format($importCard['value'], 0, ',', '.')); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="retro-card-note"><?php echo e($importCard['sub']); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="dashboard-chart dashboard-retro-panel" style="background: hsl(var(--b1)); padding: 1.5rem; border-radius: .5rem; box-shadow: 0 4px 6px rgba(0,0,0,.1); margin-bottom: 1.5rem;">
        <h6 style="font-weight: 700; margin-bottom: 1rem;">Perbandingan Data Import Gaji dan Tukin</h6>
        <div style="height: 280px;"><canvas id="importChart"></canvas></div>
    </div>

    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; width: 100%;">
        
        <div class="dashboard-chart dashboard-retro-panel dashboard-reveal" style="--reveal-delay: 320ms; background: hsl(var(--b1)); padding: 1rem; border-radius: 0.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow: hidden;">
            <h6 style="font-weight: 700; margin-bottom: 1rem;">Grafik Pemasukan dan Pengeluaran Bulanan</h6>
            <canvas id="lineChart" style="max-height: 250px; width: 100% !important;"></canvas>
        </div>
        
        <div class="dashboard-chart dashboard-retro-panel dashboard-reveal" style="--reveal-delay: 400ms; background: hsl(var(--b1)); padding: 1rem; border-radius: 0.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow: hidden;">
            <h6 style="font-weight: 700; margin-bottom: 1rem;">Grafik Perbandingan Pemasukan dan Pengeluaran Tahunan</h6>
            <canvas id="barChart" style="max-height: 250px; width: 100% !important;"></canvas>
        </div>
    </div>

    <div class="dashboard-chart dashboard-wide-chart dashboard-retro-panel dashboard-reveal" style="--reveal-delay: 480ms; background: hsl(var(--b1)); padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 1.5rem;">
    <h6 style="font-weight: 700; margin-bottom: 1rem;">Grafik Realisasi Pengeluaran Per SKPD Tahun 2026</h6>
    <div style="position: relative; height: 300px;">
        <canvas id="skpdChart"></canvas>
    </div>
</div>

    <div class="dashboard-chart dashboard-wide-chart dashboard-retro-panel dashboard-reveal" style="--reveal-delay: 560ms; background: hsl(var(--b1)); padding: 1.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-top: 1.5rem;">
    <h6 style="font-weight: 700; margin-bottom: 1rem;">Grafik Keuangan Per Kategori Semua</h6>
    
    
    <div style="overflow-x: auto; width: 100%;">
        <div style="min-width: 1000px; height: 300px;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
    
    <p style="font-size: 0.75rem; color: #858796; margin-top: 1rem;">
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kategori.
    </p>
</div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Keep chart instances on window so wire:navigate does not redeclare let variables.
    window.dashboardCharts = window.dashboardCharts || {};

    window.initDashboardCharts = function () {
        if (typeof Chart === 'undefined') return;

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const chartText = isDark ? '#ffffff' : '#16213e';
        const chartGrid = isDark ? 'rgba(226, 232, 240, .3)' : 'rgba(22, 33, 62, .14)';
        const chartPalette = isDark
            ? { navy: '#60a5fa', teal: '#2dd4bf', gold: '#fbbf24', green: '#4ade80', blueFill: 'rgba(96, 165, 250, .28)', goldFill: 'rgba(251, 191, 36, .24)' }
            : { navy: '#203a73', teal: '#087f8c', gold: '#b77908', green: '#167044', blueFill: 'rgba(8, 127, 140, .2)', goldFill: 'rgba(183, 121, 8, .18)' };
        const chartLegendColor = isDark ? '#ffffff' : '#16213e';
        const chartAxis = (title = '') => ({
            ticks: { color: chartText, font: { weight: '600' } },
            grid: { color: chartGrid },
            title: title ? { display: true, text: title, color: chartText, font: { weight: '700' } } : { display: false }
        });
        Chart.defaults.color = chartText;
        Chart.defaults.borderColor = chartGrid;
        Chart.defaults.plugins.legend.labels.color = chartLegendColor;
        Chart.defaults.plugins.tooltip.titleColor = chartText;
        Chart.defaults.plugins.tooltip.bodyColor = chartText;
        Chart.defaults.plugins.tooltip.footerColor = chartText;
        Chart.defaults.plugins.tooltip.backgroundColor = isDark ? '#16213e' : '#ffffff';
        Chart.defaults.plugins.tooltip.borderColor = chartText;
        Chart.defaults.plugins.tooltip.borderWidth = 1;
        Chart.defaults.font = {
            ...Chart.defaults.font,
            family: 'Outfit, sans-serif'
        };

        // Hancurkan chart lama jika sudah ada (mencegah error canvas in use)
        Object.values(window.dashboardCharts).forEach((chart) => chart?.destroy());
        window.dashboardCharts = {};

        const importCtx = document.getElementById('importChart');
        if (importCtx) {
            window.dashboardCharts.import = new Chart(importCtx, {
                type: 'bar',
                data: {
                    labels: ['Data Gaji', 'Data Tukin'],
                    datasets: [
                        { label: 'Jumlah Baris', data: [<?php echo json_encode($totalDataGaji, 15, 512) ?>, <?php echo json_encode($totalDataTukin, 15, 512) ?>], backgroundColor: [chartPalette.navy, chartPalette.green], borderColor: [chartPalette.navy, chartPalette.green], borderWidth: 2, borderRadius: 5, maxBarThickness: 48, yAxisID: 'y' },
                        { label: 'Nominal Transfer', data: [<?php echo json_encode($totalNominalGaji, 15, 512) ?>, <?php echo json_encode($totalNominalTukin, 15, 512) ?>], backgroundColor: [chartPalette.teal, chartPalette.gold], borderColor: [chartPalette.teal, chartPalette.gold], borderWidth: 2, borderRadius: 5, maxBarThickness: 48, yAxisID: 'y1' }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { ...chartAxis('Jumlah Baris'), beginAtZero: true, position: 'left', ticks: { color: chartText, precision: 0, font: { weight: '600' } } },
                        y1: { ...chartAxis('Nominal Transfer (Rp)'), beginAtZero: true, position: 'right', ticks: { color: chartText, callback: value => 'Rp ' + Number(value).toLocaleString('id-ID'), font: { weight: '600' } }, grid: { drawOnChartArea: false, color: chartGrid } },
                        x: chartAxis()
                    },
                    plugins: { legend: { labels: { color: chartLegendColor, usePointStyle: true, padding: 18 } }, tooltip: { callbacks: { label: context => context.dataset.label + ': ' + (context.dataset.yAxisID === 'y1' ? 'Rp ' + Number(context.raw).toLocaleString('id-ID') : Number(context.raw).toLocaleString('id-ID') + ' baris') } } }
                }
            });
        }

        // 1. Grafik Garis
        const lineCtx = document.getElementById('lineChart');
        if (lineCtx) {
            window.dashboardCharts.line = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($bulan, 15, 512) ?>,
                    datasets: [
                        { label: 'Pemasukan', data: <?php echo json_encode($dataMasuk, 15, 512) ?>, borderColor: chartPalette.teal, backgroundColor: chartPalette.blueFill, pointBackgroundColor: chartPalette.teal, pointBorderColor: isDark ? '#142b52' : '#ffffff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 7, borderWidth: 3, fill: true, tension: 0.35 },
                        { label: 'Pengeluaran', data: <?php echo json_encode($dataKeluar, 15, 512) ?>, borderColor: chartPalette.gold, backgroundColor: chartPalette.goldFill, pointBackgroundColor: chartPalette.gold, pointBorderColor: isDark ? '#142b52' : '#ffffff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 7, borderWidth: 3, fill: true, tension: 0.35 }
                    ]
                },
                options: {
                    scales: {
                        x: chartAxis(),
                        y: { ...chartAxis('Nominal (Rp)'), beginAtZero: true, ticks: { color: chartText, callback: value => 'Rp ' + Number(value).toLocaleString('id-ID'), font: { weight: '600' } } }
                    },
                    plugins: { legend: { labels: { color: chartLegendColor } } }
                }
            });
        }

        // 2. Grafik Batang
        const barCtx = document.getElementById('barChart');
        if (barCtx) {
            window.dashboardCharts.bar = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($tahun, 15, 512) ?>,
                    datasets: [
                        { label: 'Pemasukan', data: <?php echo json_encode($barMasuk, 15, 512) ?>, backgroundColor: chartPalette.teal, borderColor: chartPalette.teal, borderWidth: 1, borderRadius: 5, maxBarThickness: 52 },
                        { label: 'Pengeluaran', data: <?php echo json_encode($barKeluar, 15, 512) ?>, backgroundColor: chartPalette.gold, borderColor: chartPalette.gold, borderWidth: 1, borderRadius: 5, maxBarThickness: 52 }
                    ]
                },
                options: {
                    scales: {
                        x: chartAxis(),
                        y: { ...chartAxis('Nominal (Rp)'), beginAtZero: true, ticks: { color: chartText, callback: value => 'Rp ' + Number(value).toLocaleString('id-ID'), font: { weight: '600' } } }
                    },
                    plugins: { legend: { labels: { color: chartLegendColor } } }
                }
            });
        }

        // 3. Grafik Realisasi per SKPD
        const skpdCtx = document.getElementById('skpdChart');
        if (skpdCtx) {
            window.dashboardCharts.skpd = new Chart(skpdCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labelsSkpd, 15, 512) ?>,
                    datasets: [{
                        label: 'Realisasi (Rp)',
                        data: <?php echo json_encode($dataSkpd, 15, 512) ?>,
                        backgroundColor: chartPalette.navy,
                        borderColor: chartPalette.navy,
                        borderWidth: 1,
                        borderRadius: 4,
                        maxBarThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { labels: { color: chartLegendColor } } },
                    scales: {
                        x: { ...chartAxis(), ticks: { color: chartText, autoSkip: true, maxTicksLimit: 12, maxRotation: 0, minRotation: 0, padding: 8, font: { size: 10, weight: '600' } } },
                        y: { ...chartAxis('Nominal (Rp)'), beginAtZero: true, ticks: { color: chartText, callback: value => 'Rp ' + Number(value).toLocaleString('id-ID'), font: { weight: '600' } } }
                    }
                }
            });
        }

        // 4. Grafik Kategori (Horizontal)
        const categoryCtx = document.getElementById('categoryChart');
        if (categoryCtx) {
            window.dashboardCharts.category = new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($labelsKategori, 15, 512) ?>,
                    datasets: [{
                        label: 'Nominal',
                        data: <?php echo json_encode($dataNominalKategori, 15, 512) ?>,
                        backgroundColor: chartPalette.green,
                        borderColor: chartPalette.green,
                        borderWidth: 1,
                        borderRadius: 4,
                        maxBarThickness: 24
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: chartGrid },
                            ticks: {
                                color: chartText,
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString();
                                }
                            }
                        },
                        y: {
                            grid: { color: chartGrid },
                            ticks: {
                                color: chartText,
                                autoSkip: false
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    };

    function loadDashboardCharts() {
        if (typeof Chart !== 'undefined') {
            requestAnimationFrame(() => window.initDashboardCharts());
            return;
        }

        const script = document.querySelector('script[src*="chart.js"]');
        if (script) script.addEventListener('load', () => window.initDashboardCharts(), { once: true });
    }

    document.addEventListener("DOMContentLoaded", loadDashboardCharts, { once: true });
    document.addEventListener("livewire:navigated", () => {
        if (document.getElementById('lineChart')) loadDashboardCharts();
    });
</script>
<style>
    .dashboard-page { color: hsl(var(--bc)); }
    [data-theme="light"] .dashboard-page {
        color: #000;
    }
    [data-theme="light"] .dashboard-page select,
    [data-theme="light"] .dashboard-stat,
    [data-theme="light"] .dashboard-chart {
        background-color: #fff !important;
    }
    [data-theme="light"] .dashboard-page select {
        color: #000;
        border-color: #d1d3e2 !important;
    }
    [data-theme="light"] .dashboard-stat div:nth-child(2) {
        color: #16213e !important;
    }
    [data-theme="light"] .dashboard-stat div,
    [data-theme="light"] .dashboard-chart h6,
    [data-theme="light"] .dashboard-chart p,
    [data-theme="light"] .dashboard-page h1 {
        color: #000 !important;
    }
    .dashboard-page select {
        color: hsl(var(--bc));
        background-color: hsl(var(--b1)) !important;
        border-color: hsl(var(--bc) / .22) !important;
    }
    .dashboard-stat,
    .dashboard-chart {
        background-color: hsl(var(--b1)) !important;
        color: hsl(var(--bc));
        border-color: hsl(var(--bc) / .14);
    }
    [data-theme="dark"] .dashboard-stat div,
    [data-theme="dark"] .dashboard-chart h6,
    [data-theme="dark"] .dashboard-chart p {
        color: hsl(var(--bc) / .78) !important;
    }
    [data-theme="dark"] .dashboard-stat div:nth-child(2) {
        color: hsl(var(--bc)) !important;
    }
    [data-theme="dark"] .dashboard-page,
    [data-theme="dark"] .dashboard-page h1,
    [data-theme="dark"] .dashboard-page select,
    [data-theme="dark"] .dashboard-stat,
    [data-theme="dark"] .dashboard-chart,
    [data-theme="dark"] .dashboard-chart h6,
    [data-theme="dark"] .dashboard-chart p {
        color: #fff !important;
    }
    .dashboard-chart canvas {
        color: hsl(var(--bc));
    }
    @media (max-width: 900px) {
        .dashboard-page { padding: 1rem !important; }
        .dashboard-header { gap: 1rem; }
        .dashboard-page > div[style*="repeat(4"] { grid-template-columns: repeat(2, 1fr) !important; }
        .dashboard-page > div[style*="1fr 1fr"] { grid-template-columns: 1fr !important; }
    }
    @media (max-width: 560px) {
        .dashboard-header { align-items: flex-start !important; flex-direction: column; }
        .dashboard-page > div[style*="repeat(4"] { grid-template-columns: 1fr !important; }
    }
    .dashboard-page { animation: dashboardReveal 500ms ease-out both; }
    .dashboard-header { animation: dashboardSlide 450ms ease-out both; }
    .dashboard-stat, .dashboard-chart { animation: dashboardRise 550ms cubic-bezier(.2,.8,.2,1) both; }
    .dashboard-stat:nth-child(1) { animation-delay: 80ms; }
    .dashboard-stat:nth-child(2) { animation-delay: 140ms; }
    .dashboard-stat:nth-child(3) { animation-delay: 200ms; }
    .dashboard-stat:nth-child(4) { animation-delay: 260ms; }
    .dashboard-chart:nth-child(1) { animation-delay: 180ms; }
    .dashboard-chart:nth-child(2) { animation-delay: 240ms; }
    .dashboard-wide-chart { animation-delay: 300ms; }
    .dashboard-stat, .dashboard-chart { transition: transform 180ms ease, box-shadow 180ms ease; }
    .dashboard-stat:hover, .dashboard-chart:hover { transform: translateY(-3px); box-shadow: 0 12px 24px rgba(15, 23, 42, .14) !important; }
    @keyframes dashboardReveal { from { opacity: 0; } to { opacity: 1; } }
    @keyframes dashboardSlide { from { opacity: 0; transform: translateX(-18px); } to { opacity: 1; transform: translateX(0); } }
    @keyframes dashboardRise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }
    @media (prefers-reduced-motion: reduce) { .dashboard-page, .dashboard-header, .dashboard-stat, .dashboard-chart { animation: none !important; transition: none !important; } }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Downloads\siadik.sukabumikota.go.id\siadik.sukabumikota.go.id\resources\views/dashboard.blade.php ENDPATH**/ ?>