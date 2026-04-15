<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
class HotelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isHotel()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $hotel = Auth::user()->hotel;

        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $stats = [
            'total_rooms' => Room::where('hotel_id', $hotel->id)->count(),
            'total_bookings' => Booking::where('hotel_id', $hotel->id)->count(),
            'total_revenue' => Booking::where('hotel_id', $hotel->id)
                ->where('status', 'confirmed')
                ->sum('hotel_amount'),
            'pending_bookings' => Booking::where('hotel_id', $hotel->id)
                ->where('status', 'pending')
                ->count(),
            'available_rooms' => Room::where('hotel_id', $hotel->id)
                ->where('status', 'available')
                ->count(),
        ];

        $recentBookings = Booking::where('hotel_id', $hotel->id)
            ->with(['user', 'room'])
            ->latest()
            ->take(10)
            ->get();

        $pendingBookings = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->with(['user', 'room', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        return view('hotel.dashboard', compact('hotel', 'stats', 'recentBookings', 'pendingBookings'));
    }

    public function showProfileCreate()
    {
        if (Auth::user()->hotel) {
            return redirect()->route('hotel.profile.edit');
        }
        return view('hotel.profile-create');
    }

    public function createProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'star_rating' => 'nullable|integer|min:1|max:5',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
        ]);


        if ($request->file('image')) {

            $manager = new ImageManager(new Driver());



            $name_gen = hexdec(uniqid()) . '.' . $request->file('image')->getClientOriginalExtension();

            $img = $manager->read($request->file('image'));



            $img->save(base_path('public/storage/hotels/' . $name_gen));




            $validated['image'] = 'hotels/' . $name_gen;

        }



        $validated['user_id'] = Auth::id();
        Hotel::create($validated);

        return redirect()->route('hotel.dashboard')
            ->with('success', 'Hotel profile created successfully.');
    }

    public function showProfileEdit()
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }
        return view('hotel.profile-edit', compact('hotel'));
    }

    public function updateProfile(Request $request)
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'star_rating' => 'nullable|integer|min:1|max:5',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
        ]);

        if ($request->file('image')) {
            // Delete old image if exists
            if ($hotel->image) {
                $oldImagePath = base_path('public/storage/' . $hotel->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $manager = new ImageManager(new Driver());

            $name_gen = hexdec(uniqid()) . '.' . $request->file('image')->getClientOriginalExtension();

            $img = $manager->read($request->file('image'));

            $img->save(base_path('public/storage/hotels/' . $name_gen));

            $validated['image'] = 'hotels/' . $name_gen;
        } else {
            unset($validated['image']);
        }

        $hotel->update($validated);

        return back()->with('success', 'Hotel profile updated successfully.');
    }

    public function rooms()
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $rooms = Room::where('hotel_id', $hotel->id)->latest()->paginate(15);
        return view('hotel.rooms', compact('rooms', 'hotel'));
    }

    public function createRoom()
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }
        return view('hotel.room-create', compact('hotel'));
    }

    public function storeRoom(Request $request)
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'max_guests' => 'required|integer|min:1|max:20',
            'price_per_night' => 'required|numeric|min:0',
            'features' => 'nullable|string',
            'room_number' => 'nullable|integer',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
        ]);

        if ($request->file('image')) {
            $manager = new ImageManager(new Driver());

            $name_gen = hexdec(uniqid()) . '.' . $request->file('image')->getClientOriginalExtension();

            $img = $manager->read($request->file('image'));

            $img->save(base_path('public/storage/rooms/' . $name_gen));

            $validated['image'] = 'rooms/' . $name_gen;
        }

        $features = $request->input('features');
        if ($features) {
            $validated['features'] = is_array($features) ? $features : explode(',', $features);
        }

        $validated['hotel_id'] = $hotel->id;
        Room::create($validated);

        return redirect()->route('hotel.rooms')
            ->with('success', 'Room created successfully.');
    }

    public function editRoom($id)
    {
        $hotel = Auth::user()->hotel;
        $room = Room::where('hotel_id', $hotel->id)->findOrFail($id);
        return view('hotel.room-edit', compact('room', 'hotel'));
    }

    public function updateRoom(Request $request, $id)
    {
        $hotel = Auth::user()->hotel;
        $room = Room::where('hotel_id', $hotel->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'max_guests' => 'required|integer|min:1|max:20',
            'price_per_night' => 'required|numeric|min:0',
            'features' => 'nullable|string',
            'room_number' => 'nullable|integer',
            'status' => 'required|in:available,booked,maintenance',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
        ]);

        if ($request->file('image')) {
            // Delete old image if exists
            if ($room->image) {
                $oldImagePath = base_path('public/storage/' . $room->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $manager = new ImageManager(new Driver());

            $name_gen = hexdec(uniqid()) . '.' . $request->file('image')->getClientOriginalExtension();

            $img = $manager->read($request->file('image'));

            $img->save(base_path('public/storage/rooms/' . $name_gen));

            $validated['image'] = 'rooms/' . $name_gen;
        } else {
            unset($validated['image']);
        }

        $features = $request->input('features');
        if ($features) {
            $validated['features'] = is_array($features) ? $features : explode(',', $features);
        }

        $room->update($validated);

        return back()->with('success', 'Room updated successfully.');
    }

    public function deleteRoom($id)
    {
        $hotel = Auth::user()->hotel;
        $room = Room::where('hotel_id', $hotel->id)->findOrFail($id);

        if ($room->image) {
            $oldImagePath = base_path('public/storage/' . $room->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $room->delete();

        return back()->with('success', 'Room deleted successfully.');
    }

    public function bookings()
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $bookings = Booking::where('hotel_id', $hotel->id)
            ->with(['user', 'room', 'payment'])
            ->latest()
            ->paginate(15);

        return view('hotel.bookings', compact('bookings', 'hotel'));
    }

    public function financialReports()
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $bookings = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'confirmed')
            ->with(['user', 'room'])
            ->latest()
            ->get();

        $totalRevenue = $bookings->sum('hotel_amount');
        $totalBookings = $bookings->count();

        $monthlyRevenue = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'confirmed')
            ->selectRaw('MONTH(created_at) as month, SUM(hotel_amount) as revenue')
            ->groupBy('month')
            ->get();

        return view('hotel.financial-reports', compact('bookings', 'totalRevenue', 'totalBookings', 'monthlyRevenue', 'hotel'));
    }

    /**
     * الموافقة على حجز
     * يغير حالة الحجز إلى مؤكد ويحدث حالة الغرفة والدفع
     */
    public function approveBooking($id)
    {
        // الحصول على فندق المستخدم الحالي
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        // البحث عن الحجز المطلوب (يجب أن يكون معلقاً)
        $booking = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->with(['room', 'user', 'payment'])
            ->findOrFail($id);

        // بدء معاملة قاعدة البيانات لضمان التناسق
        DB::beginTransaction();
        try {
            // تحديث حالة الحجز إلى مؤكد
            $booking->update(['status' => 'confirmed']);

            // تحديث حالة الدفع إلى مكتمل
            if ($booking->payment) {
                $booking->payment->update(['status' => 'completed']);
            }

            // تحديث حالة الغرفة إلى محجوزة
            $booking->room->update(['status' => 'booked']);

            // إرسال إشعار للمستخدم بالموافقة
            \App\Models\Notification::create([
                'user_id' => $booking->user_id,
                'type' => 'booking_confirmed',
                'title' => 'Booking Approved',
                'message' => "Your booking for {$booking->room->name} at {$hotel->name} has been approved!",
            ]);

            // تأكيد المعاملة
            DB::commit();

            return back()->with('success', 'Booking approved successfully!');
        } catch (\Exception $e) {
            // في حالة الخطأ، التراجع عن جميع التغييرات
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to approve booking. Please try again.']);
        }
    }

    public function rejectBooking($id)
    {
        $hotel = Auth::user()->hotel;
        if (!$hotel) {
            return redirect()->route('hotel.profile.create');
        }

        $booking = Booking::where('hotel_id', $hotel->id)
            ->where('status', 'pending')
            ->with(['room', 'user', 'payment'])
            ->findOrFail($id);

        DB::beginTransaction();
        try {
            // Update booking status to cancelled
            $booking->update(['status' => 'cancelled']);

            // Update payment status to failed (refund)
            if ($booking->payment) {
                $booking->payment->update(['status' => 'failed']);
            }

            // Room status remains available (it was never changed to booked)

            // Notify user about rejection and refund
            \App\Models\Notification::create([
                'user_id' => $booking->user_id,
                'type' => 'booking_rejected',
                'title' => 'Booking Rejected',
                'message' => "Your booking for {$booking->room->name} at {$hotel->name} has been rejected. Your payment of $" . number_format($booking->total_amount, 2) . " will be refunded.",
            ]);

            DB::commit();

            return back()->with('success', 'Booking rejected. User has been notified and payment will be refunded.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to reject booking. Please try again.']);
        }
    }
}

