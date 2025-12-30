<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::available()->count(),
            'total_reservations' => Reservation::count(),
            'pending_reservations' => Reservation::pending()->count(),
            'confirmed_reservations' => Reservation::confirmed()->count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_revenue' => Reservation::where('status', 'confirmed')->sum('total_price'),
            'unread_contacts' => Contact::unread()->count(),
        ];

        $recentReservations = Reservation::with(['user', 'room'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentReservations'));
    }
}
