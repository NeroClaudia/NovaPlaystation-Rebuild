<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use Tests\TestCase;

class TwoFactorChallengeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());
    }

    public function test_two_factor_challenge_redirects_to_login_when_not_authenticated(): void
    {
        $response = $this->get(route('two-factor.login'));

        $response->assertRedirect(route('login'));
    }

    public function test_two_factor_challenge_can_be_rendered(): void
    {
        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]);

        $user = User::factory()->withTwoFactor()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->get(route('two-factor.login'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('auth/two-factor-challenge'),
            );
    }

    public function test_invalid_recovery_code_message_is_in_indonesian(): void
    {
        app()->setLocale('id');

        $user = User::factory()->withTwoFactor()->create();

        $this->withSession(['login.id' => $user->id])
            ->post(route('two-factor.login.store'), [
                'recovery_code' => 'invalid-recovery-code',
            ])
            ->assertSessionHasErrors([
                'recovery_code' => 'Kode pemulihan tidak valid. Coba kode lain yang belum pernah digunakan.',
            ]);

        $this->assertGuest();
    }
}
