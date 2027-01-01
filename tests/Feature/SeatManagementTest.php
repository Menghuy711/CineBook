<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\SeatType;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\BookingSeat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatManagementTest extends TestCase
{
    use RefreshDatabase;

    // ----- CREATE TEST USER -----
    private function createUserWithRole(string $role, string $status = 'active'): User
    {
        return User::forceCreate([
            'name' => 'Test User',
            'email' => uniqid('user_') . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'status' => $status,
        ]);
    }

    // ----- CREATE TEST CINEMA -----
    private function createCinema(): Cinema
    {
        return Cinema::create([
            'name' => 'Legend Cinema',
            'address' => 'Street 123',
            'city' => 'Phnom Penh',
            'phone' => '012345678',
            'opening_time' => '09:00',
            'closing_time' => '23:00',
            'google_map_link' => 'https://maps.google.com/?q=11.5564,104.9282',
        ]);
    }

    // ----- CREATE TEST SEAT TYPE -----
    private function createSeatType(): SeatType
    {
        return SeatType::create([
            'name' => 'Standard',
            'base_price' => 3.00,
        ]);
    }

    // ----- CREATE TEST HALL -----
    private function createHall(Cinema $cinema, SeatType $seatType): Hall
    {
        return Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ]);
    }

    // ----- CREATE BOOKING TEST DATA -----
    private function createBookingForSeat(
        Seat $seat,
        string $bookingStatus = 'pending',
        string $showtimeStatus = 'scheduled',
        ?string $showDate = null,
        string $startTime = '23:59:00',
        ?\DateTimeInterface $expiresAt = null
    ): Booking {
        $customer = $this->createUserWithRole('customer');

        $movie = Movie::create([
            'title' => 'Interstellar',
            'description' => 'A science fiction movie.',
            'genre' => 'Sci-Fi',
            'duration' => 169,
            'release_date' => '2026-12-01',
        ]);

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $seat->hall_id,
            'show_date' => $showDate ?? today()->addDay()->toDateString(),
            'start_time' => $startTime,
            'status' => $showtimeStatus,
        ]);

        $booking = Booking::create([
            'booking_reference' => uniqid('CB-'),
            'user_id' => $customer->id,
            'showtime_id' => $showtime->id,
            'total_amount' => 3.00,
            'booking_status' => $bookingStatus,
            'payment_status' => 'pending',
            'payment_method' => 'demo',
            'expires_at' => $expiresAt,
        ]);

        BookingSeat::create([
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
            'ticket_price' => 3.00,
        ]);

        return $booking;
    }

    // ==========================================
    // 1. AUTHORIZATION TESTS
    // ==========================================

    public function test_guest_cannot_access_seat_management(): void
    {
        $this->get(route('seats.index'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_seat_management(): void
    {
        $customer = $this->createUserWithRole('customer');

        $this->actingAs($customer)
            ->get(route('seats.index'))
            ->assertForbidden();
    }

    public function test_admin_can_access_seat_management(): void
    {
        $admin = $this->createUserWithRole('admin');

        $this->actingAs($admin)
            ->get(route('seats.index'))
            ->assertOk();
    }

    public function test_super_admin_can_access_seat_management(): void
    {
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->get(route('seats.index'))
            ->assertOk();
    }

    // ==========================================
    // 2. SEAT GENERATION TESTS
    // ==========================================

    public function test_admin_can_generate_seats_for_a_hall(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $response = $this->actingAs($admin)
            ->post(route('seats.store'), [
                'hall_id' => $hall->id,
                'rows' => 3,
                'seats_per_row' => 4,
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHas('success');

        $this->assertDatabaseCount('seats', 12);

        $this->assertDatabaseHas('seats', [
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('seats', [
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'C',
            'seat_number' => 4,
            'status' => 'active',
        ]);
    }

    public function test_admin_cannot_generate_seats_twice_for_the_same_hall(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $this->actingAs($admin)
            ->post(route('seats.store'), [
                'hall_id' => $hall->id,
                'rows' => 3,
                'seats_per_row' => 4,
            ])
            ->assertRedirect(route('seats.index', [
                'hall_id' => $hall->id,
            ]));

        $this->assertDatabaseCount('seats', 12);

        $response = $this->post(route('seats.store'), [
            'hall_id' => $hall->id,
            'rows' => 2,
            'seats_per_row' => 5,
        ]);

        $response->assertSessionHasErrors('hall_id');

        $this->assertDatabaseCount('seats', 12);
    }

    public function test_admin_cannot_generate_seats_with_invalid_values(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $response = $this->actingAs($admin)
            ->post(route('seats.store'), [
                'hall_id' => $hall->id,
                'rows' => 27,
                'seats_per_row' => 101,
            ]);

        $response->assertSessionHasErrors([
            'rows',
            'seats_per_row',
        ]);

        $this->assertDatabaseCount('seats', 0);
    }

    // ==========================================
    // 3. SEAT STATUS TESTS
    // ==========================================

    public function test_admin_can_update_seat_status(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ])
            ->assertRedirect(route('seats.index', [
                'hall_id' => $hall->id,
            ]));

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);

        $this->put(route('seats.update', $seat), [
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'active',
        ]);
    }

    // ==========================================
    // 4. UPCOMING BOOKING PROTECTION TESTS
    // ==========================================

    public function test_admin_cannot_deactivate_seat_with_upcoming_pending_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat(
            $seat,
            'pending',
            expiresAt: now()->addMinutes(10)
        );

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_deactivate_seat_with_expired_pending_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat(
            $seat,
            'pending',
            expiresAt: now()->subMinute()
        );

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_cannot_deactivate_seat_with_unexpired_pending_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat(
            $seat,
            'pending',
            expiresAt: now()->addMinutes(5)
        );

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_deactivate_seat_with_upcoming_expired_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($seat, 'expired');

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_cannot_deactivate_seat_with_upcoming_confirmed_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($seat, 'confirmed');

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_deactivate_seat_with_upcoming_cancelled_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($seat, 'cancelled');

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_deactivate_seat_with_booking_for_cancelled_showtime(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat(
            $seat,
            'confirmed',
            'cancelled'
        );

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);
    }

    public function test_admin_can_deactivate_seat_with_booking_for_past_showtime(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat(
            $seat,
            'confirmed',
            'scheduled',
            today()->subDay()->toDateString()
        );

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'inactive',
        ]);
    }

    public function test_seat_index_displays_validation_error_when_deactivation_is_blocked(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($seat, 'confirmed');

        $expectedMessage = 'This seat cannot be deactivated because it has upcoming bookings. Please resolve those bookings first.';

        $response = $this->actingAs($admin)
            ->from(route('seats.index', ['hall_id' => $hall->id]))
            ->followingRedirects()
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
            ]);

        $response->assertOk();
        $response->assertSee('id="validation-error-alert"', false);
        $response->assertSeeText($expectedMessage);

        $this->assertSame(1, substr_count($response->getContent(), $expectedMessage));

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'status' => 'active',
        ]);
    }

    // ==========================================
    // 5. SEAT DELETION PROTECTION TESTS
    // ==========================================

    public function test_admin_cannot_delete_seat_with_booking_history(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($seat, 'cancelled');

        $response = $this->actingAs($admin)
            ->delete(route('seats.destroy', $seat));

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('seats', [
            'id' => $seat->id,
            'hall_id' => $hall->id,
        ]);

        $this->assertDatabaseHas('booking_seats', [
            'seat_id' => $seat->id,
        ]);
    }

    public function test_admin_can_delete_seat_without_booking_history(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('seats.destroy', $seat));

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('seats', [
            'id' => $seat->id,
        ]);
    }

    public function test_list_view_disables_delete_button_only_for_seats_with_booking_history(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $bookedSeat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $freeSeat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 2,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($bookedSeat, 'cancelled');

        $response = $this->actingAs($admin)
            ->get(route('seats.index', ['hall_id' => $hall->id]));

        $response->assertOk();

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($response->getContent());
        libxml_clear_errors();
        $xpath = new \DOMXPath($dom);

        $rows = $xpath->query('//tr[contains(@class, "seat-list-row")]');
        $this->assertSame(2, $rows->length);

        $bookedRow = $rows->item(0);
        $freeRow = $rows->item(1);

        // Booked seat: disabled Delete button, no DELETE form targeting seats.destroy.
        $bookedDeleteBtn = $xpath->query('.//button[normalize-space()="Delete"]', $bookedRow)->item(0);
        $this->assertNotNull($bookedDeleteBtn);
        $this->assertTrue($bookedDeleteBtn->hasAttribute('disabled'));
        $this->assertSame('button', $bookedDeleteBtn->getAttribute('type'));
        $this->assertSame('Cannot delete a seat with booking history.', $bookedDeleteBtn->getAttribute('title'));
        $this->assertSame(
            0,
            $xpath->query('.//form[@action="' . route('seats.destroy', $bookedSeat) . '" and .//input[@name="_method" and @value="DELETE"]]', $bookedRow)->length
        );

        // Unbooked seat: enabled submit Delete button inside confirmed DELETE form.
        $freeDeleteForm = $xpath->query('.//form[@action="' . route('seats.destroy', $freeSeat) . '" and .//input[@name="_method" and @value="DELETE"]]', $freeRow)->item(0);
        $this->assertNotNull($freeDeleteForm);
        $this->assertStringContainsString('confirm(', $freeDeleteForm->getAttribute('onsubmit'));

        $freeDeleteBtn = $xpath->query('.//button[normalize-space()="Delete"]', $freeDeleteForm)->item(0);
        $this->assertNotNull($freeDeleteBtn);
        $this->assertFalse($freeDeleteBtn->hasAttribute('disabled'));
        $this->assertSame('submit', $freeDeleteBtn->getAttribute('type'));
    }

    // ==========================================
    // 6. VIEW STATE PRESERVATION TESTS
    // ==========================================

    public function test_status_update_preserves_list_view_and_status_filter(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
                'view' => 'list',
                'status_filter' => 'active',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
            'view' => 'list',
            'status_filter' => 'active',
        ]));

        $page = $this->get(route('seats.index', [
            'hall_id' => $hall->id,
            'view' => 'list',
            'status_filter' => 'active',
        ]));

        $page->assertOk();
        $page->assertSee('Seat status updated successfully!');
        $page->assertSee('data-initial-view="list"', false);
        $page->assertSee('data-initial-filter="active"', false);
        $this->assertMatchesRegularExpression('/id="seat-map-panel"[^>]*\bhidden\b/', $page->getContent());
        $page->assertSee('id="tab-list-btn"', false);
        $page->assertSee('No seats match the selected status filter.');
    }

    public function test_delete_preserves_list_view_and_error_redirect(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $freeSeat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'inactive',
        ]);

        $bookedSeat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 2,
            'status' => 'active',
        ]);

        $this->createBookingForSeat($bookedSeat, 'cancelled');

        $deleteResponse = $this->actingAs($admin)
            ->delete(route('seats.destroy', $freeSeat), [
                'view' => 'list',
                'status_filter' => 'inactive',
            ]);

        $deleteResponse->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
            'view' => 'list',
            'status_filter' => 'inactive',
        ]));

        $this->assertDatabaseMissing('seats', ['id' => $freeSeat->id]);

        $blockedResponse = $this->actingAs($admin)
            ->delete(route('seats.destroy', $bookedSeat), [
                'view' => 'list',
                'status_filter' => 'all',
            ]);

        $blockedResponse->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
            'view' => 'list',
        ]));

        $blockedResponse->assertSessionHas('error');
        $this->assertDatabaseHas('seats', ['id' => $bookedSeat->id]);
    }

    public function test_status_update_from_map_view_stays_on_map_view(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
                'view' => 'map',
            ]);

        $response->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $page = $this->get(route('seats.index', ['hall_id' => $hall->id]));
        $page->assertOk();
        $page->assertSee('data-initial-view="map"', false);
    }

    public function test_invalid_return_view_cannot_cause_unsafe_redirect(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $updateResponse = $this->actingAs($admin)
            ->put(route('seats.update', $seat), [
                'status' => 'inactive',
                'view' => 'https://evil.example/phish',
                'status_filter' => 'https://evil.example/filter',
            ]);

        $updateResponse->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $deleteResponse = $this->actingAs($admin)
            ->delete(route('seats.destroy', $seat), [
                'view' => '//evil.example/phish',
                'status_filter' => 'invalid',
            ]);

        $deleteResponse->assertRedirect(route('seats.index', [
            'hall_id' => $hall->id,
        ]));

        $this->assertDatabaseMissing('seats', ['id' => $seat->id]);
    }

    // ==========================================
    // 7. POLISH & UI REGRESSION TESTS
    // ==========================================

    public function test_generate_seats_button_is_disabled_when_no_empty_halls_exist(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        // With 1 empty hall, button must be enabled.
        $enabledPage = $this->actingAs($admin)->get(route('seats.create'));
        $enabledPage->assertOk();
        $this->assertDoesNotMatchRegularExpression('/<button[^>]*disabled[^>]*>\s*Generate Seats\s*<\/button>/', $enabledPage->getContent());

        // Once the hall has seats, button must be disabled.
        Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $disabledPage = $this->actingAs($admin)->get(route('seats.create'));
        $disabledPage->assertOk();
        $this->assertMatchesRegularExpression('/<button[^>]*disabled[^>]*>\s*Generate Seats\s*<\/button>/', $disabledPage->getContent());
    }

    public function test_single_row_label_and_filtered_footer_count_render_correctly(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 2,
            'status' => 'inactive',
        ]);

        $page = $this->actingAs($admin)->get(route('seats.index', [
            'hall_id' => $hall->id,
            'view' => 'list',
            'status_filter' => 'inactive',
        ]));

        $page->assertOk();
        $page->assertSeeText('A (1)');
        $page->assertDontSeeText('A–A (1)');
        $page->assertSeeText('Showing Hall 1 · 1 of 2 seats (inactive)');
        $page->assertSeeText('Standard — $3.00');
    }
}
