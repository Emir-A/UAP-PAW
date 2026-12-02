<?php

namespace Tests\Feature;

use App\Models\LostItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserFlowAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_login_with_nim_or_email_and_logout(): void
    {
        $this->post('/register', [
            'name' => 'Mahasiswa Uji',
            'nim' => '255150700111099',
            'email' => '  MAHASISWA@Student.UB.ac.id ',
            'program_studi' => 'Teknologi Informasi',
            'password' => 'rahasia123',
        ])
            ->assertRedirect('/login')
            ->assertSessionHas('status', 'Akun berhasil dibuat. Silakan masuk.');

        $this->assertDatabaseHas('users', [
            'nim' => '255150700111099',
            'email' => 'mahasiswa@student.ub.ac.id',
        ]);

        // Login menggunakan NIM
        $this->post('/login', [
            'identity' => '255150700111099',
            'password' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Login menggunakan Email
        $this->post('/login', [
            'identity' => 'MAHASISWA@student.ub.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'nim' => '255150700111088',
            'email' => 'valid@student.ub.ac.id',
            'password' => 'benar1234',
        ]);

        $this->from('/login')
            ->post('/login', [
                'identity' => '255150700111088',
                'password' => 'salah1234',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('identity');

        $this->assertGuest();
    }

    public function test_user_cannot_modify_or_delete_another_users_lost_item_report(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $item = LostItem::create([
            'user_id' => $owner->id,
            'item_name' => 'Tumbler Hitam',
            'description' => 'Tertinggal di kursi baris kedua.',
            'location' => 'Ruang G1.2',
            'lost_at' => now(),
            'status' => 'hilang',
        ]);

        $this->actingAs($otherUser)->get('/lost-items/'.$item->id.'/edit')->assertNotFound();
        $this->actingAs($otherUser)->patch('/lost-items/'.$item->id.'/found')->assertNotFound();
        $this->actingAs($otherUser)->delete('/lost-items/'.$item->id)->assertNotFound();

        $this->assertDatabaseHas('lost_items', [
            'id' => $item->id,
            'status' => 'hilang',
        ]);
    }
}
