<?php

namespace App\Http\Controllers;

use App\Http\Requests\Verification\VerifyEmailRequest;
use App\Http\Resources\MessageResource;
use App\Mail\VerificationCodeMail;
use App\Models\EmailVerificationCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class EmailVerificationController extends Controller
{
    private const CODE_TTL_MINUTES = 60;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_COOLDOWN_SECONDS = 60;

    public function sendCode(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return (new MessageResource(__('messages.email_already_verified')))
                ->response()
                ->setStatusCode(409);
        }

        $cooldownKey = 'otp-send:' . $user->id;

        if (Cache::has($cooldownKey)) {
            return (new MessageResource(__('messages.wait_resend')))
                ->response()
                ->setStatusCode(429);
        }

        EmailVerificationCode::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailVerificationCode::create([
            'user_id' => $user->id,
            'code' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
        ]);

        Mail::to($user->email)->send(
            new VerificationCodeMail($user, $code, app()->getLocale())
        );

        Cache::put($cooldownKey, true, self::RESEND_COOLDOWN_SECONDS);

        return (new MessageResource(__('messages.code_sent')))
            ->response()
            ->setStatusCode(200);
    }

    public function verify(VerifyEmailRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return (new MessageResource(__('messages.email_already_verified')))
                ->response()
                ->setStatusCode(409);
        }

        $otp = EmailVerificationCode::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$otp) {
            return (new MessageResource(__('messages.code_not_found')))
                ->response()
                ->setStatusCode(404);
        }

        if ($otp->isExpired()) {
            $otp->delete();

            return (new MessageResource(__('messages.code_expired')))
                ->response()
                ->setStatusCode(410);
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            $otp->delete();

            return (new MessageResource(__('messages.too_many_attempts')))
                ->response()
                ->setStatusCode(429);
        }

        if (!hash_equals($otp->code, hash('sha256', $request->input('code')))) {
            $otp->increment('attempts');
            $remaining = self::MAX_ATTEMPTS - $otp->attempts;

            return (new MessageResource(__('messages.invalid_code', ['remaining' => $remaining])))
                ->response()
                ->setStatusCode(422);
        }

        $otp->update(['verified_at' => now()]);
        $user->forceFill(['email_verified_at' => now()])->save();

        return (new MessageResource(__('messages.email_verified')))
            ->response()
            ->setStatusCode(200);
    }
}