@livewireScripts

<script>
    // 1. Inisialisasi TomSelect
    function initTomSelect(selector, options = {}) {
        const el = document.querySelector(selector);
        if (el && !el.tomselect) {
            new TomSelect(el, {
                create: false,
                sortField: { field: "text", direction: "asc" },
                plugins: ["dropdown_input"],
                maxItems: 1,
                allowEmptyOption: false,
                onChange(value) {
                    Livewire.find(el.closest("[wire\\:id]").getAttribute("wire:id")).set(el.getAttribute("wire:model"), value);
                },
                ...options,
            });
        }
    }

    // 2. Fungsi SweetAlert
    function doSwal(event, info) {
        Swal.fire({
            title: info.title,
            text: info.text,
            icon: info.icon ?? "question",
            showCancelButton: true,
            confirmButtonColor: info.confirmButtonColor ?? "#fcb700",
            cancelButtonColor: "#666666",
            confirmButtonText: info.confirmButtonText ?? "Ya !",
            cancelButtonText: "Batalkan Aksi",
        }).then((result) => {
            if (result.isConfirmed) { event && event(); }
        });
    }

    // 3. Helper Livewire Ready
    function waitForLivewireReady(callback) {
        if (window.Livewire) return callback();
        document.addEventListener('livewire:init', callback, { once: true });
    }

    // 4. Inisialisasi Event Listener Utama
    waitForLivewireReady(() => {
        // Delete Handler
        document.addEventListener('click', (e) => {
            const deleteBtn = e.target.closest('.delete-btn');
            if (deleteBtn) {
                const uuid = deleteBtn.dataset.uuid;
                const compTarget = deleteBtn.dataset.target;
                deleteSwal(() => {
                    Livewire.dispatchTo(compTarget, 'doDelete', { uuid });
                });
            }
        });

        // TomSelect Listener
        Livewire.on('setTomSelect', (data) => {
            const selectData = Object.values(data[0] ?? []);
            selectData.forEach(value => {
                const el = document.getElementById(value.selectId);
                if (el && el.tomselect) {
                    const ts = el.tomselect;
                    if (value.option) ts.addOption(value.option);
                    ts.setValue(value.value, true);
                }
            });
        });
    });
</script>

<script>
    // Penanganan Loader saat halaman selesai dimuat
    window.addEventListener('load', function() {
        const loader = document.getElementById('loader-wrapper');
        if (loader) {
            setTimeout(() => {
                loader.classList.add('loader-hidden');
            }, 800);
        }
    });
</script>

@yield('js')
@stack('js')