<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\AdminSetting;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email',
            'guest_phone' => 'required|string',
            'payment_method' => 'required|in:card,cash',
            'card_type' => 'required_if:payment_method,card|in:visa,mastercard',
            'card_number' => 'required_if:payment_method,card|string|max:19',
            'card_expiry' => 'required_if:payment_method,card|string|max:5',
            'card_cvv' => 'required_if:payment_method,card|string|max:4',
            'card_holder_name' => 'required_if:payment_method,card|string|max:255',
            'special_requests' => 'nullable|string',
        ]);

        $room = Room::with('hotel')->findOrFail($validated['room_id']);

        if ($validated['guests'] > $room->max_guests) {
            return back()->withErrors(['guests' => 'Number of guests exceeds room capacity.']);
        }

        if (!$room->isAvailable($validated['check_in'], $validated['check_out'])) {
            return back()->withErrors(['room' => 'Room is not available for the selected dates.']);
        }

        $checkIn = new \DateTime($validated['check_in']);
        $checkOut = new \DateTime($validated['check_out']);
        $nights = $checkIn->diff($checkOut)->days;
        $totalAmount = $room->price_per_night * $nights;

        $profitPercentage = AdminSetting::getProfitPercentage();
        $adminCommission = ($totalAmount * $profitPercentage) / 100;
        $hotelAmount = $totalAmount - $adminCommission;

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'room_id' => $room->id,
                'hotel_id' => $room->hotel_id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'guests' => $validated['guests'],
                'total_amount' => $totalAmount,
                'admin_commission' => $adminCommission,
                'hotel_amount' => $hotelAmount,
                'status' => 'pending', // Changed to pending - waiting for hotel approval
                'guest_name' => $validated['guest_name'],
                'guest_email' => $validated['guest_email'],
                'guest_phone' => $validated['guest_phone'],
                'special_requests' => $validated['special_requests'] ?? null,
            ]);

            $paymentDetails = [];
            if ($validated['payment_method'] === 'card') {
                $paymentDetails = [
                    'card_type' => $validated['card_type'] ?? null,
                    'card_last_four' => substr(str_replace(' ', '', $validated['card_number'] ?? ''), -4),
                    'card_holder_name' => $validated['card_holder_name'] ?? null,
                ];
            }

            Payment::create([
                'booking_id' => $booking->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $totalAmount,
                'status' => 'pending', // Payment pending until hotel approves
                'transaction_id' => $validated['payment_method'] === 'card' ? 'TXN' . time() : null,
                'payment_details' => $paymentDetails,
            ]);

            // Don't change room status yet - wait for hotel approval
            // Room status will be updated when hotel approves the booking

            // Notify user that booking is pending
            Notification::create([
                'user_id' => Auth::id(),
                'type' => 'booking_pending',
                'title' => 'Booking Pending Approval',
                'message' => "Your booking for {$room->name} is pending hotel approval. You will be notified once the hotel responds.",
            ]);

            // Notify hotel owner about new booking request
            $hotelOwner = $room->hotel->user;
            Notification::create([
                'user_id' => $hotelOwner->id,
                'type' => 'new_booking_request',
                'title' => 'New Booking Request',
                'message' => "You have a new booking request for {$room->name} from {$validated['guest_name']}.",
            ]);

            DB::commit();

            return redirect()->route('user.bookings.show', $booking->id)
                ->with('success', 'Booking request submitted successfully! Waiting for hotel approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to process booking. Please try again.']);
        }
    }

    public function show($id)
    {
        $booking = Booking::with(['room.hotel', 'payment'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    public function pdf($id)
    {
        $booking = Booking::with(['room.hotel', 'payment', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        // Configure DomPDF options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Arial');

        // Create DomPDF instance
        $dompdf = new Dompdf($options);

        // Load HTML content
        $html = view('bookings.pdf', compact('booking'))->render();

        // Load HTML to DomPDF
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render PDF
        $dompdf->render();

        // Generate filename
        $filename = 'booking-receipt-' . $booking->id . '-' . date('Y-m-d') . '.pdf';

        // Stream PDF for download
        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}

