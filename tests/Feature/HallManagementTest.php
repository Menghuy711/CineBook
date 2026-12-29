<?php

namespace Tests\Feature;

use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\SeatType;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HallManagementTest extends TestCase
{
    use RefreshDatabase;

    // ----- CREATE TEST USER -----
    private function createUserWithRole(string $role, string $status = 'active'): User
    {
        $user = User::factory()->create();
        $user->role = $role;
        $user->status = $status;
        $user->save();

        return $user;
    }

    // ----- CREATE TEST CINEMA -----
    private function createCinema(string $name = 'Legend Cinema', string $city = 'Phnom Penh'): Cinema
    {
        return Cinema::create([
            'name' => $name,
            'address' => 'Street 123',
            'city' => $city,
            'phone' => '012345678',
            'opening_time' => '09:00',
            'closing_time' => '23:00',
            'google_map_link' => 'https://maps.google.com/?q=11.5564,104.9282',
        ]);
    }

    // ----- CREATE TEST SEAT TYPE -----
    private function createSeatType(
        string $name = 'Standard',
        float $basePrice = 3.00
    ): SeatType {
        return SeatType::create([
            'name' => $name,
            'base_price' => $basePrice,
        ]);
    }

    // ----- GUEST ACCESS -----
    public function test_guest_cannot_access_hall_management_routes(): void
    {
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ]);

        $this->get(route('halls.index'))->assertRedirect('/login');
        $this->get(route('halls.create'))->assertRedirect('/login');
        $this->post(route('halls.store'), [])->assertRedirect('/login');
        $this->get(route('halls.edit', $hall))->assertRedirect('/login');
        $this->put(route('halls.update', $hall), [])->assertRedirect('/login');
        $this->delete(route('halls.destroy', $hall))->assertRedirect('/login');
    }

    // ----- CUSTOMER ACCESS -----
    public function test_customer_cannot_access_hall_management_routes(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ]);

        $this->actingAs($customer);

        $this->get(route('halls.index'))->assertForbidden();
        $this->get(route('halls.create'))->assertForbidden();
        $this->post(route('halls.store'), [])->assertForbidden();
        $this->get(route('halls.edit', $hall))->assertForbidden();
        $this->put(route('halls.update', $hall), [])->assertForbidden();
        $this->delete(route('halls.destroy', $hall))->assertForbidden();
    }

    // ----- INACTIVE ADMIN ACCESS -----
    public function test_inactive_admin_cannot_access_hall_management(): void
    {
        $inactiveAdmin = $this->createUserWithRole('admin', 'inactive');

        $this->actingAs($inactiveAdmin)
            ->get(route('halls.index'))
            ->assertForbidden();
    }

    // ----- SUPER ADMIN ACCESS -----
    public function test_super_admin_can_access_hall_management(): void
    {
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->get(route('halls.index'))
            ->assertOk()
            ->assertSee('Hall Management')
            ->assertSee('No cinema halls yet');
    }

    // ----- HALL CRUD -----
    public function test_admin_can_create_read_update_and_delete_hall(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinemaA = $this->createCinema('Cinema A', 'Phnom Penh');
        $cinemaB = $this->createCinema('Cinema B', 'Siem Reap');
        $seatType = $this->createSeatType();

        $this->actingAs($admin);

        // Create
        $this->get(route('halls.create'))
            ->assertOk()
            ->assertSee('Cinema A - Phnom Penh')
            ->assertSee('Cinema B - Siem Reap')
            ->assertSee('Standard');

        $storeResponse = $this->post(route('halls.store'), [
            'cinema_id' => $cinemaA->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1',
            'screening_format' => 'IMAX',
        ]);

        $storeResponse->assertRedirect(route('halls.index'))
            ->assertSessionHas('success', 'Hall created successfully!');

        $hall = Hall::firstOrFail();

        $this->assertSame($cinemaA->id, $hall->cinema_id);
        $this->assertSame($seatType->id, $hall->seat_type_id);
        $this->assertSame('Hall 1', $hall->name);
        $this->assertSame('IMAX', $hall->screening_format);

        // Read
        $this->get(route('halls.index'))
            ->assertOk()
            ->assertSee('Hall 1')
            ->assertSee('Cinema A')
            ->assertSee('IMAX')
            ->assertSee('Standard')
            ->assertSee('$3.00');

        // Edit form
        $this->get(route('halls.edit', $hall))
            ->assertOk()
            ->assertSee('Hall 1')
            ->assertSee('Cinema B - Siem Reap')
            ->assertSee('Standard');

        // Update
        $updateResponse = $this->put(route('halls.update', $hall), [
            'cinema_id' => $cinemaB->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1 Updated',
            'screening_format' => '4DX',
        ]);

        $updateResponse->assertRedirect(route('halls.index'))
            ->assertSessionHas('success', 'Hall updated successfully!');

        $hall->refresh();

        $this->assertSame($cinemaB->id, $hall->cinema_id);
        $this->assertSame($seatType->id, $hall->seat_type_id);
        $this->assertSame('Hall 1 Updated', $hall->name);
        $this->assertSame('4DX', $hall->screening_format);

        // Delete (no dependent seats or showtimes)
        $deleteResponse = $this->delete(route('halls.destroy', $hall));

        $deleteResponse->assertRedirect(route('halls.index'))
            ->assertSessionHas('success', 'Hall deleted successfully!');

        $this->assertDatabaseMissing('halls', ['id' => $hall->id]);
    }

    // ----- VALIDATION -----
    public function test_validation_rejects_invalid_hall_inputs_and_allows_supported_formats(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $this->actingAs($admin);

        // Missing required fields
        $this->post(route('halls.store'), [])
            ->assertSessionHasErrors([
                'cinema_id',
                'seat_type_id',
                'name',
                'screening_format',
            ]);

        // Invalid seat type
        $this->post(route('halls.store'), [
            'cinema_id' => $cinema->id,
            'seat_type_id' => 99999,
            'name' => 'Invalid Seat Type Hall',
            'screening_format' => '2D',
        ])->assertSessionHasErrors(['seat_type_id']);

        // Invalid cinema_id, overly long name, unsupported format
        $this->post(route('halls.store'), [
            'cinema_id' => 99999,
            'seat_type_id' => $seatType->id,
            'name' => str_repeat('A', 256),
            'screening_format' => 'VR',
        ])->assertSessionHasErrors([
            'cinema_id',
            'name',
            'screening_format',
        ]);

        // All 5 supported screening formats
        foreach (['2D', '3D', '4DX', 'ScreenX', 'IMAX'] as $index => $format) {
            $this->post(route('halls.store'), [
                'cinema_id' => $cinema->id,
                'seat_type_id' => $seatType->id,
                'name' => "Format Hall {$index}",
                'screening_format' => $format,
            ])->assertRedirect(route('halls.index'))
                ->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('halls', 5);
    }

    // ----- PREVENT DELETION WHEN SEATS EXIST -----
    public function test_hall_cannot_be_deleted_when_seats_exist(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Seated Hall',
            'screening_format' => '2D',
        ]);

        Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
        ]);

        $this->actingAs($admin)
            ->delete(route('halls.destroy', $hall))
            ->assertRedirect(route('halls.index'))
            ->assertSessionHas(
                'error',
                'This hall cannot be deleted because it has existing seats.'
            );

        $this->assertDatabaseHas('halls', ['id' => $hall->id]);
    }

    // ----- PREVENT SEAT TYPE CHANGE WHEN SEATS EXIST -----
    public function test_hall_seat_type_cannot_be_changed_when_seats_exist(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();

        $standard = $this->createSeatType('Standard', 3.00);
        $vip = $this->createSeatType('VIP', 6.00);

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $standard->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ]);

        Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $standard->id,
            'seat_row' => 'A',
            'seat_number' => 1,
        ]);

        $this->actingAs($admin);

        // Attempt to change Standard to VIP.
        $this->put(route('halls.update', $hall), [
            'cinema_id' => $cinema->id,
            'seat_type_id' => $vip->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ])
            ->assertRedirect(route('halls.edit', $hall))
            ->assertSessionHasErrors([
                'seat_type_id' => 'You cannot change the seat type because this hall already has seats.',
            ]);

        // Confirm the original seat type remains unchanged.
        $hall->refresh();

        $this->assertSame($standard->id, $hall->seat_type_id);

        // Changing other hall information is still allowed.
        $this->put(route('halls.update', $hall), [
            'cinema_id' => $cinema->id,
            'seat_type_id' => $standard->id,
            'name' => 'Updated Hall 1',
            'screening_format' => '3D',
        ])
            ->assertRedirect(route('halls.index'))
            ->assertSessionHas('success', 'Hall updated successfully!');

        $hall->refresh();

        $this->assertSame('Updated Hall 1', $hall->name);
        $this->assertSame('3D', $hall->screening_format);
        $this->assertSame($standard->id, $hall->seat_type_id);
    }

    // ----- PREVENT DELETION WHEN SHOWTIMES EXIST -----
    public function test_hall_cannot_be_deleted_when_showtimes_exist(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Scheduled Hall',
            'screening_format' => '3D',
        ]);

        $movie = Movie::create([
            'title' => 'Test Movie',
            'description' => 'Description',
            'genre' => 'Drama',
            'duration' => 120,
            'release_date' => '2026-12-01',
        ]);

        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2026-12-30',
            'start_time' => '18:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin)
            ->delete(route('halls.destroy', $hall))
            ->assertRedirect(route('halls.index'))
            ->assertSessionHas(
                'error',
                'This hall cannot be deleted because it has existing showtimes.'
            );

        $this->assertDatabaseHas('halls', ['id' => $hall->id]);
    }
}
