<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\ForgotPasswordOtpController;
use App\Mail\ResetPasswordOtpMail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ForgotPasswordOtpTest extends TestCase
{
    use DatabaseTransactions;

    private function makeActiveUser(string $role = '4'): User
    {
        return User::create([
            'nama' => 'SICEPAT Showroom ' . uniqid(),
            'email' => 'sicepat_' . uniqid() . '@simora.test',
            'role' => $role,
            'status' => 1,
            'is_verified' => true,
            'hp' => '081234567890',
            'password' => Hash::make('OldPassword123!'),
        ]);
    }

    public function test_login_page_links_to_forgot_password_and_otp_pages_render(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee(route('password.request'), false);

        $this->get(route('password.request'))
            ->assertStatus(200)
            ->assertSee('Lupa Kata Sandi');

        $this->get(route('password.reset.form'))
            ->assertStatus(200)
            ->assertSee('Verifikasi OTP Email');
    }

    public function test_user_can_request_otp_email_and_reset_password(): void
    {
        Mail::fake();
        $user = $this->makeActiveUser();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect(route('password.reset.form'));
        $response->assertSessionHas('success');

        $capturedOtp = null;
        Mail::assertSent(ResetPasswordOtpMail::class, function (ResetPasswordOtpMail $mail) use ($user, &$capturedOtp) {
            $capturedOtp = $mail->otpCode;
            return $mail->hasTo($user->email) && preg_match('/^\d{6}$/', $mail->otpCode) === 1;
        });

        $this->assertNotNull($capturedOtp);
        $record = DB::table('password_reset_tokens')->where('email', $user->email)->first();
        $this->assertNotNull($record);
        $this->assertTrue(Hash::check($capturedOtp, $record->token));

        $resetResp = $this->post(route('password.reset.update'), [
            'email' => $user->email,
            'otp' => $capturedOtp,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $resetResp->assertRedirect(route('login'));
        $resetResp->assertSessionHas('success');

        $this->assertNull(DB::table('password_reset_tokens')->where('email', $user->email)->first());

        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
        $this->assertFalse(Hash::check('OldPassword123!', $user->password));
    }

    public function test_expired_otp_is_rejected_and_removed(): void
    {
        $user = $this->makeActiveUser('2');
        $otp = '482913';

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now()->subMinutes(ForgotPasswordOtpController::OTP_EXPIRY_MINUTES + 1),
            ]
        );

        $resp = $this->post(route('password.reset.update'), [
            'email' => $user->email,
            'otp' => $otp,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $resp->assertRedirect();
        $resp->assertSessionHas('error');
        $this->assertNull(DB::table('password_reset_tokens')->where('email', $user->email)->first());

        $user->refresh();
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    public function test_five_wrong_otp_attempts_invalidate_token(): void
    {
        $user = $this->makeActiveUser('2');
        $realOtp = '654321';

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($realOtp),
                'created_at' => now(),
            ]
        );

        for ($i = 0; $i < ForgotPasswordOtpController::MAX_OTP_ATTEMPTS; $i++) {
            $resp = $this->post(route('password.reset.update'), [
                'email' => $user->email,
                'otp' => '000000',
                'password' => 'NewPassword123!',
                'password_confirmation' => 'NewPassword123!',
            ]);
            $resp->assertSessionHas('error');
        }

        $this->assertNull(DB::table('password_reset_tokens')->where('email', $user->email)->first());

        // Even the real OTP no longer works after lockout
        $this->post(route('password.reset.update'), [
            'email' => $user->email,
            'otp' => $realOtp,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertSessionHas('error');

        $user->refresh();
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }
}
