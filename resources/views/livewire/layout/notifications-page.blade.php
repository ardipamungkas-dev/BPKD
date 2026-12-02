<div class="mx-auto flex w-full max-w-4xl flex-col gap-4">
    <x-main.page-header title="Notifikasi">
        <button type="button" class="btn btn-sm btn-neutral" wire:click="markAllAsRead">Tandai semua dibaca</button>
    </x-main.page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-base-100 shadow-sm">
        @forelse ($notifications as $notification)
            <button type="button" wire:click="open('{{ $notification->id }}')" class="flex w-full items-start gap-4 border-b border-slate-100 p-5 text-left transition hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-blue-50/50' }}">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">{{ strtoupper(substr($notification->data['pesan'] ?? 'N', 0, 1)) }}</span>
                <span class="min-w-0 flex-1">
                    <span class="block text-sm font-semibold text-slate-800">{{ $notification->data['pesan'] ?? 'Notifikasi' }}</span>
                    <span class="mt-1 block text-xs text-slate-500">{{ $notification->data['keterangan'] ?? 'Informasi sistem' }} · {{ $notification->created_at->diffForHumans() }}</span>
                </span>
                @if (!$notification->read_at)<span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-600"></span>@endif
            </button>
        @empty
            <div class="p-12 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
        @endforelse
    </div>
    {{ $notifications->links() }}
</div>
