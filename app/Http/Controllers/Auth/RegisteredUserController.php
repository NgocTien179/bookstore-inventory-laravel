<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    private const OTP_EXPIRES_MINUTES = 5;
    private const RESEND_COOLDOWN_SECONDS = 60;
    private const MAX_OTP_ATTEMPTS = 5;

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Validate registration info, generate OTP, send email, and redirect to OTP verification.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'fullname' => ['required', 'string', 'min:2', 'max:100'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ],
            [
                'username.required' => 'Vui lòng nhập tên đăng nhập.',
                'username.min' => 'Tên đăng nhập phải có ít nhất 3 ký tự.',
                'username.max' => 'Tên đăng nhập không được vượt quá 30 ký tự.',
                'username.regex' => 'Tên đăng nhập chỉ được chứa chữ cái không dấu, số và dấu gạch dưới (_).',
                'username.unique' => 'Tên đăng nhập này đã có người sử dụng. Vui lòng chọn tên khác.',

                'email.required' => 'Vui lòng nhập địa chỉ email.',
                'email.email' => 'Địa chỉ email không đúng định dạng (VD: ten@gmail.com).',
                'email.max' => 'Email không được vượt quá 255 ký tự.',
                'email.unique' => 'Email này đã được đăng ký. Bạn có thể đăng nhập hoặc dùng email khác.',

                'fullname.required' => 'Vui lòng nhập họ và tên.',
                'fullname.min' => 'Họ và tên phải có ít nhất 2 ký tự.',
                'fullname.max' => 'Họ và tên không được vượt quá 100 ký tự.',

                'password.required' => 'Vui lòng nhập mật khẩu.',
                'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
                'password.confirmed' => 'Mật khẩu xác nhận không khớp với mật khẩu đã nhập.',
            ]
        );

        $otp = (string) random_int(100000, 999999);

        $request->session()->put('pending_register', [
            'username' => trim($validated['username']),
            'email' => trim($validated['email']),
            'fullname' => trim($validated['fullname']),
            'password_hashed' => Hash::make($validated['password']),
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES)->timestamp,
            'resend_available_at' => now()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->timestamp,
            'attempts' => 0,
        ]);

        $mailResult = $this->sendOtpEmail($validated['email'], $validated['fullname'], $otp);

        return redirect()->route('register.otp')
            ->with('status', $mailResult['status'])
            ->with('dev_otp_notice', $mailResult['dev_notice']);
    }

    /**
     * Show OTP verification form.
     */
    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('pending_register');

        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['register' => 'Phiên đăng ký đã hết hạn hoặc chưa tồn tại. Vui lòng nhập lại thông tin.']);
        }

        $remainingSeconds = max(0, (int) ($pending['expires_at'] - now()->timestamp));
        $resendWaitSeconds = max(0, (int) ($pending['resend_available_at'] - now()->timestamp));

        return view('auth.verify-otp', [
            'email' => $pending['email'],
            'fullname' => $pending['fullname'],
            'remainingSeconds' => $remainingSeconds,
            'resendWaitSeconds' => $resendWaitSeconds,
        ]);
    }

    /**
     * Verify OTP and create user account.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_register');

        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['register' => 'Phiên xác nhận OTP đã hết hạn. Vui lòng đăng ký lại.']);
        }

        $request->validate(
            [
                'otp' => ['required', 'digits:6'],
            ],
            [
                'otp.required' => 'Vui lòng nhập mã OTP gồm 6 chữ số đã gửi về email.',
                'otp.digits' => 'Mã OTP phải gồm đúng 6 chữ số (0–9).',
            ]
        );

        if (now()->timestamp > $pending['expires_at']) {
            return back()->withErrors([
                'otp' => 'Mã OTP đã hết hạn (quá ' . self::OTP_EXPIRES_MINUTES . ' phút). Vui lòng bấm "Gửi lại mã OTP".',
            ]);
        }

        if ($pending['attempts'] >= self::MAX_OTP_ATTEMPTS) {
            $request->session()->forget('pending_register');
            return redirect()->route('register')->withErrors([
                'register' => 'Bạn đã nhập sai OTP quá ' . self::MAX_OTP_ATTEMPTS . ' lần. Vui lòng đăng ký lại.',
            ]);
        }

        if (!Hash::check($request->input('otp'), $pending['otp_hash'])) {
            $pending['attempts'] += 1;
            $request->session()->put('pending_register', $pending);

            $left = self::MAX_OTP_ATTEMPTS - $pending['attempts'];
            return back()->withErrors([
                'otp' => $left > 0
                    ? "Mã OTP không chính xác. Bạn còn {$left} lần thử."
                    : 'Bạn đã nhập sai OTP quá số lần cho phép. Vui lòng bấm "Gửi lại mã OTP" hoặc đăng ký lại.',
            ])->withInput();
        }

        // Kiểm tra lại lần cuối tránh trùng username/email khi 2 phiên chạy song song
        $exists = User::where('username', $pending['username'])
            ->orWhere('email', $pending['email'])
            ->exists();

        if ($exists) {
            $request->session()->forget('pending_register');
            return redirect()->route('register')->withErrors([
                'register' => 'Tên đăng nhập hoặc email vừa được sử dụng bởi tài khoản khác.',
            ]);
        }

        User::create([
            'username' => $pending['username'],
            'email' => $pending['email'],
            'fullname' => $pending['fullname'],
            'password_hashed' => $pending['password_hashed'],
            'role' => 'Customer',
            'status' => 'Active',
        ]);

        $request->session()->forget('pending_register');

        return redirect()->route('login')
            ->with('status', 'Xác nhận email thành công! Tài khoản đã được tạo, bạn có thể đăng nhập ngay.');
    }

    /**
     * Resend a fresh OTP code.
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_register');

        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['register' => 'Phiên đăng ký đã hết hạn. Vui lòng nhập lại thông tin.']);
        }

        $wait = (int) ($pending['resend_available_at'] - now()->timestamp);
        if ($wait > 0) {
            return back()->withErrors([
                'otp' => "Vui lòng đợi {$wait} giây trước khi yêu cầu gửi lại mã OTP.",
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $pending['otp_hash'] = Hash::make($otp);
        $pending['expires_at'] = now()->addMinutes(self::OTP_EXPIRES_MINUTES)->timestamp;
        $pending['resend_available_at'] = now()->addSeconds(self::RESEND_COOLDOWN_SECONDS)->timestamp;
        $pending['attempts'] = 0;

        $request->session()->put('pending_register', $pending);

        $mailResult = $this->sendOtpEmail($pending['email'], $pending['fullname'], $otp);

        return redirect()->route('register.otp')
            ->with('status', $mailResult['status'])
            ->with('dev_otp_notice', $mailResult['dev_notice']);
    }

    /**
     * Send OTP email with graceful local fallback if SMTP is not reachable.
     */
    private function sendOtpEmail(string $email, string $fullname, string $otp): array
    {
        try {
            Mail::to($email)->send(new RegisterOtpMail($otp, $fullname, self::OTP_EXPIRES_MINUTES));

            return [
                'status' => "Đã gửi mã OTP 6 chữ số tới email {$email}. Vui lòng kiểm tra hộp thư (kể cả mục Spam).",
                'dev_notice' => null,
            ];
        } catch (\Throwable $e) {
            Log::warning("OTP email could not be sent via SMTP to {$email}: {$e->getMessage()} | OTP={$otp}");

            if (app()->isLocal()) {
                return [
                    'status' => "Đã tạo mã OTP xác nhận cho email {$email}.",
                    'dev_notice' => "Máy chủ SMTP/Mailhog chưa chạy ở môi trường local. Mã OTP test của bạn là: {$otp} (đã ghi vào storage/logs/laravel.log).",
                ];
            }

            return [
                'status' => "Không thể gửi email lúc này, vui lòng thử gửi lại mã OTP sau ít phút.",
                'dev_notice' => null,
            ];
        }
    }
}
