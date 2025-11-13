<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ✅ التحقق من الحقول المطلوبة
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // ✅ البحث عن المستخدم
        $user = User::where('email', $credentials['email'])->first();

        // ✅ التحقق من كلمة المرور
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // ✅ إنشاء توكن جديد باستخدام Sanctum
        $token = $user->createToken('api_token')->plainTextToken;

        // ✅ إعادة البيانات للمستخدم
        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'token' => $token,
        ]);
    }

    /**
     * تسجيل الخروج - Logout
     */
    public function logout(Request $request)
    {
        // ✅ حذف جميع التوكنات الخاصة بالمستخدم الحالي
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
