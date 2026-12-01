<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_profile_routes(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->get('/profile/edit')->assertRedirect('/login');
        $this->put('/profile', [
            'name' => 'Baru',
            'email' => 'baru@example.com',
        ])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_and_update_profile_information(): void
    {
        $user = User::factory()->create([
            'name' => 'Testing Account',
            'nim' => '123456789012345',
            'email' => 'testaccount@student.ub.ac.id',
            'program_studi' => 'Teknologi Informasi',
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Testing Account')
            ->assertSee('123456789012345')
            ->assertSee('testaccount@student.ub.ac.id')
            ->assertSee('Teknologi Informasi');

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Testing Account Baru',
                'email' => '  BARU@Student.UB.ac.id  ',
                'program_studi' => 'Sistem Informasi',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Testing Account Baru', $user->name);
        $this->assertSame('baru@student.ub.ac.id', $user->email);
        $this->assertSame('Sistem Informasi', $user->program_studi);
        $this->assertSame('123456789012345', $user->nim);
    }

    public function test_user_cannot_update_email_to_another_users_email(): void
    {
        User::factory()->create(['email' => 'taken@student.ub.ac.id']);
        $user = User::factory()->create(['email' => 'mine@student.ub.ac.id']);

        $this->actingAs($user)
            ->from('/profile/edit')
            ->put('/profile', [
                'name' => 'Tetap Sama',
                'email' => 'taken@student.ub.ac.id',
            ])
            ->assertRedirect('/profile/edit')
            ->assertSessionHasErrors('email');
    }

    public function test_user_can_change_password_with_valid_current_password_and_rejects_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'password123',
        ]);

        $this->actingAs($user)
            ->from('/profile/edit')
            ->put('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'salah12345',
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertRedirect('/profile/edit')
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->put('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'password123',
                'password' => 'sandibaru123',
                'password_confirmation' => 'sandibaru123',
            ])
            ->assertRedirect('/profile')
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertTrue(Hash::check('sandibaru123', $user->password));
    }
}
