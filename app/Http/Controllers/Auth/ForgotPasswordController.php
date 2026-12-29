<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email'    => 'صيغة البريد الإلكتروني غير صحيحة.',
        ]);

        $email = strtolower(trim($request->email));
        $account = $this->findAccountByEmail($email);

        if (! $account) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'لا يوجد حساب مسجّل بهذا البريد الإلكتروني.']);
        }

        $otp = (string) random_int(100000, 999999);

        DB::table('password_reset_otps')->where('email', $email)->delete();
        DB::table('password_reset_otps')->insert([
            'email'      => $email,
            'code'       => Hash::make($otp),
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Mail::to($email)->send(new ResetPasswordOtpMail($otp, 10));

        return redirect()
            ->route('password.reset.form', ['email' => $email])
            ->with('success', 'تم إرسال رمز التحقق (6 أرقام) إلى بريدك الإلكتروني.');
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', [
            'email' => $request->query('email', old('email')),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'otp'      => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'otp.digits'         => 'رمز التحقق يجب أن يتكون من 6 أرقام.',
            'password.min'       => 'كلمة المرور يجب أن تكون 8 محارف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $email = strtolower(trim($request->email));
        $record = DB::table('password_reset_otps')->where('email', $email)->first();

        if (! $record) {
            return back()->withInput()->withErrors(['otp' => 'لم يتم طلب رمز تحقق لهذا البريد أو انتهت صلاحيته.']);
        }

        if (now()->greaterThan($record->expires_at)) {
            DB::table('password_reset_otps')->where('email', $email)->delete();
            return back()->withInput()->withErrors(['otp' => 'انتهت صلاحية الرمز، يرجى طلب رمز جديد.']);
        }

        if ($record->attempts >= 5) {
            DB::table('password_reset_otps')->where('email', $email)->delete();
            return back()->withInput()->withErrors(['otp' => 'تم تجاوز عدد المحاولات المسموح بها، اطلب رمزاً جديداً.']);
        }

        if (! Hash::check($request->otp, $record->code)) {
            DB::table('password_reset_otps')->where('id', $record->id)->increment('attempts');
            return back()->withInput()->withErrors(['otp' => 'رمز التحقق غير صحيح.']);
        }

        $account = $this->findAccountByEmail($email);
        if (! $account) {
            return back()->withErrors(['email' => 'الحساب غير موجود.']);
        }

        $account->password = Hash::make($request->password);
        $account->save();

        DB::table('password_reset_otps')->where('email', $email)->delete();

        return redirect()
            ->route('login')
            ->with('success', 'تم تحديث كلمة المرور بنجاح، يمكنك تسجيل الدخول الآن.');
    }

    private function findAccountByEmail(string $email)
    {
        foreach (['superAdmin', 'admin', 'user'] as $guard) {
            $provider = config("auth.guards.{$guard}.provider");
            $modelClass = config("auth.providers.{$provider}.model");

            if ($modelClass && class_exists($modelClass)) {
                $account = $modelClass::where('email', $email)->first();
                if ($account) {
                    return $account;
                }
            }
        }

        return null;
    }
}
