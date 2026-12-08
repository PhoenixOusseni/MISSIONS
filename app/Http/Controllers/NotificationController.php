<?php

namespace App\Http\Controllers;

use App\Models\MissionNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = MissionNotification::with('mission')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        $nonLues = MissionNotification::where('user_id', auth()->id())
            ->where('lu', false)->count();

        return view('notifications.index', compact('notifications', 'nonLues'));
    }

    public function marquerLue(MissionNotification $notification)
    {
        abort_if($notification->user_id !== auth()->id(), 403);
        $notification->marquerLue();

        if ($notification->mission_id) {
            return redirect()->route('missions.show', $notification->mission_id);
        }

        if ($notification->lien && str_starts_with($notification->lien, url('/'))) {
            return redirect($notification->lien);
        }

        return back();
    }

    public function lireTout()
    {
        MissionNotification::where('user_id', auth()->id())
            ->where('lu', false)
            ->update(['lu' => true, 'lu_at' => now()]);

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
