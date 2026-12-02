<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FloorMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_directory_links_to_the_selected_room_and_time(): void
    {
        $this->seed();

        $mapUrl = route('floor-map.index', ['floor' => 'F3', 'room' => 'F3.9a', 'day' => 1, 'time' => '11:00']);

        $this->get('/rooms?building=F&day=1&time=11:00')
            ->assertOk()
            ->assertSee('href="'.e($mapUrl).'"', false)
            ->assertDontSee('room=F3.10', false)
            ->assertDontSee('floor=F11', false);

        $this->get($mapUrl)->assertOk()
            ->assertViewHas('initialRoom', 'F3.9a')
            ->assertViewHas('time', '11:00');
    }

    public function test_room_without_a_panorama_still_has_its_schedule(): void
    {
        $this->seed();

        $response = $this->get('/map?floor=F3&day=1&time=11:00')->assertOk();
        $floor = $response->viewData('tourFloors')['F3'];
        $rooms = collect($floor['rooms'])->keyBy('code');

        $this->assertArrayNotHasKey('F3.10', $rooms->all());
        $this->assertNull($rooms['F3.9a']['tour_media']);
        $this->assertTrue($rooms['F3.9a']['is_busy']);
        $this->assertSame('import-85', $rooms['F3.9a']['active_session_id']);
        $this->assertCount(2, $rooms['F3.9a']['sessions']);
        $this->assertNull($rooms['F3.9b']['tour_media']);
        $this->assertNotNull($rooms['F3.1']['tour_media']);
        $this->assertSame(106, $floor['tour_default_media']);
    }

    public function test_schematic_keeps_the_selected_room_when_the_time_changes(): void
    {
        $this->get('/map?floor=F3&room=F3.8&day=1&time=09:00')
            ->assertOk()
            ->assertSee('Denah skematis')
            ->assertSee('data-floor-plan="F3"', false)
            ->assertSee('data-room-code="F3.8" aria-pressed="true"', false)
            ->assertViewHas('initialRoom', 'F3.8');
    }

    public function test_second_floor_places_the_rooms_and_landmarks_from_the_sketch(): void
    {
        $response = $this->get('/map?floor=F2&room=F2.2&day=1&time=09:00')->assertOk();

        $response->assertViewHas('initialFloor', 'F2')
            ->assertViewHas('initialRoom', 'F2.2')
            ->assertSee('class="vt360-atrium-plan"', false)
            ->assertSee('Tangga')
            ->assertSee('Toilet')
            ->assertSee('Jadwal belum tersedia')
            ->assertDontSee('data-room-code="F2.3"', false)
            ->assertSee('data-room-code="F2.2" aria-pressed="true"', false)
            ->assertSeeInOrder([
                'data-room-code="F2.9"',
                'data-room-code="F2.8"',
                'data-room-code="F2.6"',
                'data-room-code="F2.5"',
                'data-room-code="F2.4"',
                '>F2.3<',
                'data-room-code="F2.2"',
                'data-room-code="F2.1"',
            ], false);
    }

    public function test_third_floor_places_the_left_classrooms_and_landmarks_from_the_sketch(): void
    {
        $this->get('/map?floor=F3&room=F3.13')->assertOk()
            ->assertSee('class="vt360-classroom-plan"', false)
            ->assertDontSee('Area duduk')
            ->assertSee('Nomor ruang masih sementara.')
            ->assertDontSee('data-room-code="F3.10"', false)
            ->assertDontSee('value="room:F3.10"', false)
            ->assertDontSee('data-room-code="F3.10a"', false)
            ->assertDontSee('data-room-code="F3.10b"', false)
            ->assertSeeInOrder([
                'style="grid-area: 5 / 31 / 10 / 35"',
                '>F3.10a<',
                'Jadwal belum tersedia',
                'style="grid-area: 5 / 37 / 10 / 41"',
                '>F3.10b<',
                'Jadwal belum tersedia',
                'data-room-code="F3.18"',
                'data-room-code="F3.16"',
                'data-room-code="F3.14"',
                'data-room-code="F3.17"',
                'data-room-code="F3.15"',
                'data-room-code="F3.13" aria-pressed="true"',
                'data-room-code="F3.11"',
                'data-room-code="F3.12"',
                'style="grid-area: 12 / 29 / 17 / 33"',
                'data-room-code="F3.8"',
                'style="grid-area: 17 / 21 / 22 / 25"',
                'data-room-code="F3.2"',
                'style="grid-area: 17 / 29 / 22 / 33"',
                'data-room-code="F3.6"',
                'style="grid-area: 24 / 21 / 29 / 25"',
                'data-room-code="F3.7"',
                'style="grid-area: 24 / 25 / 29 / 29"',
                'data-room-code="F3.5"',
                'style="grid-area: 24 / 31 / 29 / 35"',
                'data-room-code="F3.9a"',
                'style="grid-area: 24 / 37 / 29 / 41"',
                'data-room-code="F3.9b"',
            ], false)
            ->assertViewHas('initialRoom', 'F3.13');
    }

    public function test_fourth_floor_matches_the_corrected_room_blocks(): void
    {
        $response = $this->get('/map?floor=F4&room=F4.9')->assertOk();
        $response->assertViewHas('initialRoom', 'F4.9');

        $document = new \DOMDocument;
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $plan = '//*[@data-floor-plan="F4"]//div[@class="vt360-classroom-plan"]';

        $this->assertSame(12, $xpath->query($plan.'/button')->length);
        $this->assertSame(2, $xpath->query($plan.'/div[@data-aisle]')->length);
        $this->assertSame(3, $xpath->query($plan.'/button[starts-with(@style, "grid-area: 7 / ") and contains(@style, " / 12 / ")]')->length);
        $this->assertSame(1, $xpath->query($plan.'/button[@data-room-code="F4.9" and @style="grid-area: 7 / 2 / 11 / 6"]')->length);
        $this->assertSame(3, $xpath->query($plan.'/button[starts-with(@style, "grid-area: 12 / ") and contains(@style, " / 17 / ")]')->length);
        $this->assertSame(1, $xpath->query($plan.'/div[text()="Toilet"]')->length);
        $this->assertSame(2, $xpath->query($plan.'/div[text()="Lift"]')->length);
        $this->assertSame(1, $xpath->query($plan.'/div[text()="Tangga"]')->length);
        $this->assertSame(0, $xpath->query($plan.'/div[text()="Area duduk"]')->length);
    }
}
