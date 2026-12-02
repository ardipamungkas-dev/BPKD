<div class="dropdown dropdown-end">
    <div tabindex="0" role="button" class="btn btn-ghost btn-circle">
        <div class="indicator">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 stroke-base-content/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            @if(isset($unreadCount) && $unreadCount > 0)
                <span class="badge badge-xs badge-error indicator-item animate-pulse"></span>
            @endif
        </div>
    </div>
    
    {{-- Kotak Dropdown DaisyUI Clean White Style --}}
    <div tabindex="0" class="mt-3 z-[60] dropdown-content card card-compact w-88 sm:w-96 bg-base-100 shadow-2xl border border-base-content/10 rounded-2xl">
        <div class="card-body p-5 gap-3">
            
            {{-- Header Notifikasi --}}
            <div class="flex items-center justify-between pb-3 border-b border-base-200">
                <h2 class="text-sm font-bold text-base-content tracking-tight">Notification</h2>
                @if(isset($unreadCount) && $unreadCount > 0)
                    <span class="badge badge-primary badge-sm font-semibold">
                        {{ $unreadCount }} new
                    </span>
                @endif
            </div>

            {{-- List Item Notifikasi (Dibatasi 5 atau semua secara dinamis) --}}
            <div class="max-h-80 overflow-y-auto space-y-2 pr-1">
                @forelse($notifications as $notification)
                    <div class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-base-200/50 transition-colors cursor-pointer group">
                        {{-- Avatar Inisial Bundar DaisyUI --}}
                        <div class="avatar placeholder flex-shrink-0">
                            <div class="bg-primary text-primary-content rounded-full w-9 h-9 font-bold text-xs shadow-sm">
                                <span>{{ strtoupper(substr($notification->data['pesan'] ?? 'S', 0, 1)) }}</span>
                            </div>
                        </div>
                        
                        {{-- Teks Notifikasi & Waktu --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-base-content leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                {{ $notification->data['pesan'] }}
                            </p>
                            <p class="text-[10px] text-base-content/50 mt-1 font-medium">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-base-content/50 italic">
                        Tidak ada notifikasi baru
                    </div>
                @endforelse
            </div>

            {{-- Tombol See All / Toggle Lihat Semua (Muncul jika total notifikasi lebih dari 5) --}}
            @if(isset($unreadCount) && $unreadCount > 5)
                <div class="pt-2 border-t border-base-200">
                    <button type="button" wire:click="toggleShowAll" class="btn btn-neutral w-full text-xs font-semibold rounded-xl shadow-md">
                        {{ $showAll ? 'Tampilkan Lebih Sedikit' : 'See All Notifications' }}
                    </button>
                </div>
            @endif

        </div>
    </div>
</div>