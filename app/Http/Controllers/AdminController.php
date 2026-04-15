<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Booking;
use App\Models\AdminSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AdminController extends Controller
{
    /**
     * إنشاء middleware للتحقق من صلاحيات الادمن
     * يتحقق من أن المستخدم مسجل دخول وأن لديه صلاحيات ادمن
     */
    public function __construct()
    {
        $this->middleware('auth'); // التحقق من تسجيل الدخول
        $this->middleware(function ($request, $next) {
            // التحقق من وجود المستخدم
            if (!Auth::check()) {
                return redirect()->route('login');
            }

            // التحقق من أن المستخدم لديه صلاحيات ادمن
            if (!Auth::user() || !Auth::user()->isAdmin()) {
                abort(403, 'Access denied. Admin privileges required.');
            }

            return $next($request);
        });
    }

    /**
     * عرض لوحة تحكم الادمن مع الإحصائيات
     * يجمع إحصائيات عن المستخدمين والفنادق والحجوزات
     */
    public function dashboard()
    {
        // جمع الإحصائيات الأساسية
        $stats = [
            'total_users' => User::where('role', 'user')->count(), // عدد المستخدمين العاديين
            'total_hotels' => Hotel::count(), // عدد الفنادق
            'total_bookings' => Booking::count(), // إجمالي الحجوزات
            'total_revenue' => Booking::where('status', 'confirmed')->sum('admin_commission'), // إجمالي الإيرادات
            'pending_bookings' => Booking::where('status', 'pending')->count(), // الحجوزات المعلقة
            'banned_users' => User::where('is_banned', true)->count(), // المستخدمون المحظورون
            'banned_hotels' => Hotel::where('is_banned', true)->count(), // الفنادق المحظورة
        ];

        // جلب آخر 10 حجوزات مع معلومات المستخدم والفندق والغرفة
        $recentBookings = Booking::with(['user', 'hotel', 'room'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }

    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function hotels()
    {
        $hotels = Hotel::with('user')->latest()->paginate(15);
        return view('admin.hotels', compact('hotels'));
    }

    public function banUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_banned' => true]);
        return back()->with('success', 'User banned successfully.');
    }

    public function unbanUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_banned' => false]);
        return back()->with('success', 'User unbanned successfully.');
    }

    public function banHotel($id)
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->update(['is_banned' => true]);
        return back()->with('success', 'Hotel banned successfully.');
    }

    public function unbanHotel($id)
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->update(['is_banned' => false]);
        return back()->with('success', 'Hotel unbanned successfully.');
    }

    public function settings()
    {
        $profitPercentage = AdminSetting::getProfitPercentage();
        return view('admin.settings', compact('profitPercentage'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'profit_percentage' => 'required|numeric|min:0|max:100',
        ]);

        AdminSetting::setProfitPercentage($validated['profit_percentage']);
        return back()->with('success', 'Profit percentage updated successfully.');
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'hotel', 'room', 'payment'])
            ->latest()
            ->paginate(15);
        return view('admin.bookings', compact('bookings'));
    }

    // Hotel Management Methods
    public function showHotel($id)
    {
        $hotel = Hotel::with('user', 'rooms')->findOrFail($id);
        return view('admin.hotel-show', compact('hotel'));
    }

    public function editHotel($id)
    {
        $hotel = Hotel::with('user')->findOrFail($id);
        return view('admin.hotel-edit', compact('hotel'));
    }

    /**
     * تحديث معلومات الفندق
     * يقوم بتحديث بيانات الفندق مع معالجة رفع الصور
     */
    public function updateHotel(Request $request, $id)
    {
        // البحث عن الفندق أو إرجاع خطأ 404
        $hotel = Hotel::findOrFail($id);

        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'name' => 'required|string|max:255', // اسم الفندق مطلوب
            'description' => 'required|string', // الوصف مطلوب
            'image' => 'nullable|image|max:2048', // الصورة اختيارية، حجم أقصى 2MB
            'address' => 'required|string|max:255', // العنوان مطلوب
            'city' => 'required|string|max:100', // المدينة مطلوبة
            'country' => 'required|string|max:100', // الدولة مطلوبة
            'phone' => 'required|string|max:20', // الهاتف مطلوب
            'email' => 'required|email|max:255', // البريد الإلكتروني مطلوب
            'star_rating' => 'nullable|integer|min:1|max:5', // التصنيف من 1-5
            'amenities' => 'nullable|array', // المرافق مصفوفة اختيارية
            'amenities.*' => 'string', // كل عنصر في المرافق نص
        ]);

        // معالجة رفع الصورة إذا تم رفع صورة جديدة
        if ($request->file('image')) {
            // حذف الصورة القديمة إذا كانت موجودة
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
            // إذا لم يتم رفع صورة جديدة، إزالة الصورة من البيانات المحدثة
            unset($validated['image']);
        }

        // تحديث بيانات الفندق
        $hotel->update($validated);

        // إعادة التوجيه إلى صفحة عرض الفندق مع رسالة نجاح
        return redirect()->route('admin.hotels.show', $hotel->id)
            ->with('success', 'Hotel updated successfully.');
    }

    public function deleteHotel($id)
    {
        $hotel = Hotel::findOrFail($id);

        if ($hotel->image) {
            $oldImagePath = base_path('public/storage/' . $hotel->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        // Delete all room images
        foreach ($hotel->rooms as $room) {
            if ($room->image) {
                $oldImagePath = base_path('public/storage/' . $room->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }

        $hotel->delete();

        return redirect()->route('admin.hotels')
            ->with('success', 'Hotel deleted successfully.');
    }

    // Room Management Methods
    public function showRoom($hotelId, $roomId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $room = Room::where('hotel_id', $hotelId)->findOrFail($roomId);
        return view('admin.room-show', compact('hotel', 'room'));
    }

    public function editRoom($hotelId, $roomId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $room = Room::where('hotel_id', $hotelId)->findOrFail($roomId);
        return view('admin.room-edit', compact('hotel', 'room'));
    }

    public function updateRoom(Request $request, $hotelId, $roomId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $room = Room::where('hotel_id', $hotelId)->findOrFail($roomId);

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

        return redirect()->route('admin.hotels.show', $hotelId)
            ->with('success', 'Room updated successfully.');
    }

    public function deleteRoom($hotelId, $roomId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        $room = Room::where('hotel_id', $hotelId)->findOrFail($roomId);

        if ($room->image) {
            $oldImagePath = base_path('public/storage/' . $room->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        $room->delete();

        return redirect()->route('admin.hotels.show', $hotelId)
            ->with('success', 'Room deleted successfully.');
    }

    public function createRoom($hotelId)
    {
        $hotel = Hotel::findOrFail($hotelId);
        return view('admin.room-create', compact('hotel'));
    }

    public function storeRoom(Request $request, $hotelId)
    {
        $hotel = Hotel::findOrFail($hotelId);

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
        $validated['status'] = 'available';
        Room::create($validated);

        return redirect()->route('admin.hotels.show', $hotelId)
            ->with('success', 'Room created successfully.');
    }

    /**
     * عرض جميع الغرف في النظام
     * يعرض قائمة بجميع الغرف من جميع الفنادق مع إمكانية التعديل
     */
    public function rooms()
    {
        // جلب جميع الغرف مع معلومات الفنادق الخاصة بها
        $rooms = Room::with('hotel')
            ->latest()
            ->paginate(20);

        return view('admin.rooms', compact('rooms'));
    }
}

