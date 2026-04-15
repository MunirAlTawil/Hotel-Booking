<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * معالجة تسجيل الدخول
     * يتحقق من بيانات المستخدم ويوجهه حسب نوعه (ادمن/فندق/مستخدم)
     */
    public function login(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $credentials = $request->validate([
            'email' => 'required|email', // البريد الإلكتروني مطلوب وصحيح
            'password' => 'required', // كلمة المرور مطلوبة
        ]);

        // محاولة تسجيل الدخول مع خيار "تذكرني"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // إعادة توليد جلسة المستخدم للأمان
            $request->session()->regenerate();
            $user = Auth::user();

            // التحقق من أن الحساب غير محظور
            if ($user->is_banned) {
                Auth::logout(); // تسجيل الخروج
                return back()->withErrors(['email' => 'Your account has been banned.']);
            }

            // توجيه المستخدم حسب نوعه
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard'); // لوحة تحكم الادمن
            } elseif ($user->isHotel()) {
                return redirect()->route('hotel.dashboard'); // لوحة تحكم الفندق
            } else {
                return redirect()->route('user.dashboard'); // لوحة تحكم المستخدم
            }
        }

        // في حالة فشل تسجيل الدخول
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * معالجة تسجيل حساب جديد
     * ينشئ حساب جديد ويوجه المستخدم حسب نوعه
     */
    public function register(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'name' => 'required|string|max:255', // الاسم مطلوب
            'email' => 'required|string|email|max:255|unique:users', // البريد يجب أن يكون فريد
            'password' => ['required', 'confirmed', Password::defaults()], // كلمة المرور مع التأكيد
            'role' => 'required|in:user,hotel', // نوع الحساب: مستخدم أو فندق
        ]);

        // إنشاء المستخدم الجديد مع تشفير كلمة المرور
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // تشفير كلمة المرور
            'role' => strtolower(trim($validated['role'])), // تحويل إلى أحرف صغيرة وإزالة المسافات
        ]);

        // تسجيل دخول المستخدم تلقائياً بعد التسجيل
        Auth::login($user);

        // توجيه المستخدم حسب نوعه
        if ($user->isHotel()) {
            return redirect()->route('hotel.profile.create'); // إنشاء ملف الفندق
        }

        return redirect()->route('user.dashboard'); // لوحة تحكم المستخدم
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}

