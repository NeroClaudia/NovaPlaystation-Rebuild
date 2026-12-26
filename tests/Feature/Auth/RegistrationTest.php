<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(
            Features::registration()
        );
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get(route('register'))
            ->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(
            route('register.store'),
            $this->validPayload()
        );

        $this->assertAuthenticated();

        $response->assertRedirect(
            route('dashboard', absolute: false)
        );

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'role' => UserRole::Customer->value,
        ]);
    }

    public function test_phone_number_is_required(): void
    {
        $data = $this->validPayload();

        unset($data['phone']);

        $this->post(route('register.store'), $data)
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_invalid_phone_number_is_rejected(): void
    {
        $data = $this->validPayload();

        $data['phone'] = '12345';

        $this->post(route('register.store'), $data)
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_duplicate_phone_number_is_rejected(): void
    {
        User::factory()->create([
            'phone' => '081234567890',
        ]);

        $data = $this->validPayload();

        $data['phone'] = '+6281234567890';

        $this->post(route('register.store'), $data)
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_international_phone_is_normalized(): void
    {
        $data = $this->validPayload();

        $data['phone'] = '+62 812-3456-7890';

        $this->post(route('register.store'), $data)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'phone' => '081234567890',
        ]);
    }

    public function test_public_registration_cannot_assign_admin_role(): void
    {
        $data = $this->validPayload();

        $data['role'] = UserRole::Admin->value;

        $this->post(route('register.store'), $data)
            ->assertSessionHasErrors('role');

        $this->assertGuest();

        $this->assertDatabaseMissing('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_registration_validation_messages_are_in_indonesian(): void
    {
        app()->setLocale('id');

        $this->post(route('register.store'), [])
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap wajib diisi.',
                'email' => 'Email wajib diisi.',
                'phone' => 'Nomor HP wajib diisi.',
                'password' => 'Kata sandi wajib diisi.',
            ]);

        $this->assertGuest();
    }

    public function test_password_confirmation_message_is_in_indonesian(): void
    {
        app()->setLocale('id');

        $data = $this->validPayload();

        $data['password_confirmation'] = 'different-password';

        $this->post(route('register.store'), $data)
            ->assertSessionHasErrors([
                'password' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

        $this->assertGuest();
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }
}
