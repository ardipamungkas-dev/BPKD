<?php

namespace App\Livewire\Layout;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationIcon extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        if (!$user) {
            return view('livewire.layout.notification-icon', [
                'notifications' => collect(),
                'unreadCount' => 0,
                'total' => 0,
            ]);
        }

        $query = $user->unreadNotifications()->latest();
        if (! $user->hasAnyRole(['MeGGi', 'Administrator'])) {
            $query->where('data->id_skpd', (int) $user->id_skpd);
        }

        $notifications = $query->limit(5)->get();
        $unreadCount = (clone $query)->count();

        return view('livewire.layout.notification-icon', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'total' => $unreadCount,
        ]);
    }
}