<?php

namespace App\Livewire\Layout;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

class NotificationsPage extends Component
{
    public function open(string $id): void
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
    }

    public function markAllAsRead(): void
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    #[Layout('layouts.master')]
    public function render()
    {
        $user = Auth::user();
        $query = $user->notifications()->latest();

        if (! $user->hasAnyRole(['MeGGi', 'Administrator'])) {
            $query->where('data->id_skpd', (int) $user->id_skpd);
        }

        return view('livewire.layout.notifications-page', [
            'notifications' => $query->paginate(15),
        ]);
    }
}
