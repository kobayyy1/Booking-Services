<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    use AuthorizesRequests;


    public function index()
    {
        // Mengambil semua booking milik pengguna yang terautentikasi
        $bookings = Auth::user()->bookings()->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('bookings.create');
    }

    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'service_type' => 'required|string',
            'vehicle_brand' => 'required|string|max:50',
            'vehicle_model' => 'required|string|max:50',
            'vehicle_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'vehicle_plate' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'description' => 'nullable|string|max:500',
            'bukti_pembayaran' => 'required|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:2048',
        ]);

        // Handle file upload
        $paymentProofPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $paymentProofPath = $file->store('bukti_pembayarans', 'public');
        }

        // Create a new booking
        $bookingData = $validated;
        $bookingData['bukti_pembayaran'] = $paymentProofPath;

        $booking = Auth::user()->bookings()->create($bookingData);

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking created successfully! We will confirm your appointment soon.');
    }



    public function show(Booking $booking)
    {
        // Memastikan pengguna hanya dapat melihat booking miliknya
        // $this->authorize('view', $booking);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {

        if (!in_array($booking->status, [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        // Mengupdate status booking menjadi dibatalkan
        $booking->update(['status' => Booking::STATUS_CANCELLED]);

        return redirect()->route('bookings.index')
            ->with('success', 'Booking cancelled successfully.');
    }
}
