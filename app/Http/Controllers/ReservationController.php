<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of user's reservations
     */
    public function index()
    {
        $reservations = Reservation::forUser(Auth::id())
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new reservation
     */
    public function create(Request $request)
    {
        $rooms = Room::available()->get();
        $selectedRoom = null;

        if ($request->has('room_id')) {
            $selectedRoom = Room::find($request->room_id);
        }

        return view('reservations.create', compact('rooms', 'selectedRoom'));
    }

    /**
     * Store a newly created reservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'phone' => 'required|string|max:20',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Check room availability for selected dates
        if (!$room->isAvailableForDates($validated['check_in'], $validated['check_out'])) {
            return back()->withErrors(['room_id' => 'Kamar tidak tersedia untuk tanggal yang dipilih.'])->withInput();
        }

        // Check capacity
        if ($validated['guests'] > $room->capacity) {
            return back()->withErrors(['guests' => 'Jumlah tamu melebihi kapasitas kamar.'])->withInput();
        }

        // Calculate total price
        $checkIn = \Carbon\Carbon::parse($validated['check_in']);
        $checkOut = \Carbon\Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        $totalPrice = $room->price * $nights;

        // Create reservation
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'room_id' => $validated['room_id'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests'],
            'phone' => $validated['phone'],
            'special_requests' => $validated['special_requests'],
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('reservations.show', $reservation)
            ->with('success', 'Reservasi berhasil dibuat! Silakan tunggu konfirmasi dari pihak hotel.');
    }

    /**
     * Display the specified reservation
     */
    public function show(Reservation $reservation)
    {
        // Ensure user can only view their own reservations
        if ($reservation->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $reservation->load('room', 'user');

        return view('reservations.show', compact('reservation'));
    }

    /**
     * Cancel a reservation
     */
    public function cancel(Reservation $reservation)
    {
        // Ensure user can only cancel their own reservations
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->status !== 'pending') {
            return back()->withErrors(['error' => 'Hanya reservasi dengan status pending yang dapat dibatalkan.']);
        }

        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    /**
     * Download reservation as PDF
     */
    public function downloadPdf(Reservation $reservation)
    {
        // Ensure user can only download their own reservations
        if ($reservation->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $reservation->load('room', 'user');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reservations.pdf', compact('reservation'));
        
        $filename = 'reservasi-' . str_pad($reservation->id, 6, '0', STR_PAD_LEFT) . '.pdf';
        
        return $pdf->download($filename);
    }
}
