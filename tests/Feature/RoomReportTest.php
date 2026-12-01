<?php

namespace Tests\Feature;

use App\Models\RoomReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoomReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_report_routes(): void
    {
        $this->get('/reports')->assertRedirect('/login');
        $this->get('/reports/create')->assertRedirect('/login');
        $this->post('/reports', [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_create_view_update_and_delete_room_report_with_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/reports')
            ->assertOk()
            ->assertSee('Belum ada laporan kondisi ruangan');

        $tinyPng = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );
        $photo = UploadedFile::fake()->createWithContent('proyektor.png', $tinyPng);

        $this->actingAs($user)
            ->post('/reports', [
                'room' => 'G1.2',
                'category' => 'proyektor',
                'title' => 'Proyektor mati total',
                'description' => 'Lampu indikator tidak menyala saat dihubungkan ke listrik.',
                'photo' => $photo,
            ])
            ->assertRedirect('/reports')
            ->assertSessionHas('status', 'Laporan ruangan berhasil dikirim.');

        $report = RoomReport::firstOrFail();
        $this->assertSame($user->id, $report->user_id);
        $this->assertSame('baru', $report->status);
        $this->assertNotNull($report->photo_path);
        Storage::disk('public')->assertExists($report->photo_path);

        $oldPhotoPath = $report->photo_path;

        $this->actingAs($user)
            ->get('/reports/'.$report->id)
            ->assertOk()
            ->assertSee('Proyektor mati total')
            ->assertSee('G1.2');

        $newPhoto = UploadedFile::fake()->createWithContent('proyektor-baru.png', $tinyPng);

        $this->actingAs($user)
            ->put('/reports/'.$report->id, [
                'room' => 'G1.2',
                'category' => 'proyektor',
                'title' => 'Proyektor mati total (sudah dicek teknisi)',
                'description' => 'Sedang menunggu penggantian kabel HDMI dan lampu.',
                'status' => 'diproses',
                'photo' => $newPhoto,
            ])
            ->assertRedirect('/reports')
            ->assertSessionHas('status', 'Laporan ruangan berhasil diperbarui.');

        $report->refresh();
        $this->assertSame('diproses', $report->status);
        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($report->photo_path);

        $latestPhotoPath = $report->photo_path;

        $this->actingAs($user)
            ->delete('/reports/'.$report->id)
            ->assertRedirect('/reports')
            ->assertSessionHas('status', 'Laporan ruangan berhasil dihapus.');

        $this->assertDatabaseMissing('room_reports', ['id' => $report->id]);
        Storage::disk('public')->assertMissing($latestPhotoPath);
    }

    public function test_room_report_rejects_invalid_category_and_empty_required_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/reports/create')
            ->post('/reports', [
                'room' => '',
                'category' => 'kategori_palsu',
                'title' => '',
                'description' => '',
            ])
            ->assertRedirect('/reports/create')
            ->assertSessionHasErrors(['room', 'category', 'title', 'description']);
    }

    public function test_user_cannot_access_update_or_delete_another_users_room_report(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $report = $owner->roomReports()->create([
            'room' => 'F3.10',
            'category' => 'listrik',
            'title' => 'AC ruang bocor',
            'description' => 'Air menetes di dekat meja depan.',
        ]);

        $this->actingAs($intruder)->get('/reports/'.$report->id)->assertNotFound();
        $this->actingAs($intruder)->get('/reports/'.$report->id.'/edit')->assertNotFound();

        $this->actingAs($intruder)->put('/reports/'.$report->id, [
            'room' => 'F3.10',
            'category' => 'listrik',
            'title' => 'Diubah orang lain',
            'description' => 'Tidak boleh berhasil.',
            'status' => 'selesai',
        ])->assertNotFound();

        $this->actingAs($intruder)->delete('/reports/'.$report->id)->assertNotFound();
        $this->assertDatabaseHas('room_reports', [
            'id' => $report->id,
            'title' => 'AC ruang bocor',
        ]);
    }
}
