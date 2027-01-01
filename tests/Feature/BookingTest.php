<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Seat;
use App\Models\SeatType;
use App\Models\Showtime;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    // ==========================================
    // HELPER METHODS
    // ==========================================

    /**
     * Create a test user with a specific role.
     */
    private function createUserWithRole(
        string $role,
        string $status = 'active'
    ): User {
        return User::forceCreate([
            'name' => ucfirst(str_replace('_', ' ', $role)) . ' User',
            'email' => uniqid('user_') . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'status' => $status,
        ]);
    }

    /**
     * Create a test cinema.
     */
    private function createCinema(): Cinema
    {
        return Cinema::create([
            'name' => 'Legend Cinema',
            'address' => 'Street 123',
            'city' => 'Phnom Penh',
            'phone' => '012345678',
            'opening_time' => '09:00',
            'closing_time' => '23:00',
            'google_map_link' => 'https://maps.google.com',
        ]);
    }

    /**
     * Create a test seat type.
     */
    private function createSeatType(
        string $name = 'Standard',
        float $price = 3.00
    ): SeatType {
        return SeatType::create([
            'name' => $name,
            'base_price' => $price,
        ]);
    }

    /**
     * Create a test hall.
     */
    private function createHall(
        Cinema $cinema,
        SeatType $seatType,
        string $name = 'Hall 1'
    ): Hall {
        return Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => $name,
            'screening_format' => '2D',
        ]);
    }

    /**
     * Create a test movie.
     */
    private function createMovie(
        string $title = 'Interstellar',
        int $duration = 169
    ): Movie {
        return Movie::create([
            'title' => $title,
            'description' => 'A test movie description.',
            'genre' => 'Sci-Fi',
            'duration' => $duration,
            'release_date' => '2026-12-01',
        ]);
    }

    /**
     * Create a future showtime.
     */
    private function createShowtime(
        Movie $movie,
        Hall $hall,
        ?string $date = null,
        string $time = '23:59',
        string $status = 'scheduled'
    ): Showtime {
        return Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => $date ?? today()->addDays(2)->toDateString(),
            'start_time' => $time,
            'status' => $status,
        ]);
    }

    /**
     * Create a test seat.
     */
    private function createSeat(
        Hall $hall,
        SeatType $seatType,
        string $row = 'A',
        int $number = 1,
        string $status = 'active'
    ): Seat {
        return Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => $row,
            'seat_number' => $number,
            'status' => $status,
        ]);
    }

    /**
     * Create a booking for testing seat reservations.
     */
    private function createBooking(
        Showtime $showtime,
        User $customer,
        string $status = 'confirmed',
        ?Carbon $expiresAt = null
    ): Booking {
        return Booking::create([
            'booking_reference' => 'CB-' . strtoupper(uniqid()),
            'user_id' => $customer->id,
            'showtime_id' => $showtime->id,
            'total_amount' => 3.00,
            'booking_status' => $status,
            'payment_status' => 'pending',
            'payment_method' => 'demo',
            'expires_at' => $expiresAt,
        ]);
    }

    /**
     * Create a booking with a reserved seat.
     */
    private function reserveSeat(
        Showtime $showtime,
        User $customer,
        Seat $seat,
        string $status = 'confirmed',
        ?Carbon $expiresAt = null
    ): Booking {
        $booking = $this->createBooking(
            $showtime,
            $customer,
            $status,
            $expiresAt
        );

        $booking->bookingSeats()->create([
            'seat_id' => $seat->id,
            'ticket_price' => 3.00,
        ]);

        return $booking;
    }

    // ==========================================
    // 1. CUSTOMER SHOWTIME ACCESS TESTS
    // ==========================================

    public function test_guest_cannot_access_customer_showtimes(): void
    {
        $this->get(route('customer.showtimes.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_customer_showtimes(): void
    {
        $admin = $this->createUserWithRole('admin');

        $this->actingAs($admin)
            ->get(route('customer.showtimes.index'))
            ->assertForbidden();
    }

    public function test_super_admin_cannot_access_customer_showtimes(): void
    {
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($superAdmin)
            ->get(route('customer.showtimes.index'))
            ->assertForbidden();
    }

    public function test_customer_can_access_customer_showtimes(): void
    {
        $customer = $this->createUserWithRole('customer');

        $this->actingAs($customer)
            ->get(route('customer.showtimes.index'))
            ->assertOk()
            ->assertViewIs('customer.showtimes.index');
    }

    public function test_customer_showtimes_page_returns_empty_collection_when_no_showtimes_exist(): void
    {
        $customer = $this->createUserWithRole('customer');

        $this->actingAs($customer)
            ->get(route('customer.showtimes.index'))
            ->assertOk()
            ->assertViewHas('showtimes', function ($showtimes) {
                return $showtimes->isEmpty();
            });
    }

    public function test_customer_only_sees_future_scheduled_showtimes(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $futureShowtime = $this->createShowtime(
            $movie,
            $hall,
            today()->addDays(2)->toDateString()
        );

        $cancelledShowtime = $this->createShowtime(
            $movie,
            $hall,
            today()->addDays(3)->toDateString(),
            '23:59',
            'cancelled'
        );

        $pastShowtime = $this->createShowtime(
            $movie,
            $hall,
            today()->subDay()->toDateString(),
            '10:00'
        );

        $response = $this->actingAs($customer)
            ->get(route('customer.showtimes.index'));

        $response->assertOk()
            ->assertViewHas('showtimes', function ($showtimes) use (
                $futureShowtime,
                $cancelledShowtime,
                $pastShowtime
            ) {
                return $showtimes->contains('id', $futureShowtime->id)
                    && ! $showtimes->contains('id', $cancelledShowtime->id)
                    && ! $showtimes->contains('id', $pastShowtime->id);
            });
    }

    // ==========================================
    // 2. SEAT SELECTION ACCESS TESTS
    // ==========================================

    public function test_guest_cannot_access_seat_selection(): void
    {
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $this->get(route('bookings.seats', $showtime))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_select_seats_for_cancelled_showtime(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = $this->createShowtime(
            $movie,
            $hall,
            today()->addDays(2)->toDateString(),
            '23:59',
            'cancelled'
        );

        $this->actingAs($customer)
            ->get(route('bookings.seats', $showtime))
            ->assertNotFound();
    }

    public function test_customer_cannot_select_seats_for_past_showtime(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = $this->createShowtime(
            $movie,
            $hall,
            today()->subDay()->toDateString(),
            '10:00'
        );

        $this->actingAs($customer)
            ->get(route('bookings.seats', $showtime))
            ->assertNotFound();
    }

    // ==========================================
    // 3. BOOKING ACCESS TESTS
    // ==========================================

    public function test_guest_cannot_create_booking(): void
    {
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $this->post(route('bookings.store', $showtime), [
            'selected_seats' => [1],
        ])->assertRedirect(route('login'));
    }

    public function test_admin_cannot_create_customer_booking(): void
    {
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $this->actingAs($admin)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertForbidden();
    }

    // ==========================================
    // 4. SEAT VALIDATION TESTS
    // ==========================================

    public function test_booking_requires_at_least_one_selected_seat(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [],
            ])
            ->assertSessionHasErrors('selected_seats');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_seat_that_does_not_exist(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [99999],
            ])
            ->assertSessionHasErrors('selected_seats.0');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_inactive_seat(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat(
            $hall,
            $seatType,
            'A',
            1,
            'inactive'
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertSessionHasErrors('selected_seats');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_seat_from_another_hall(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();

        $hall1 = $this->createHall($cinema, $seatType, 'Hall 1');
        $hall2 = $this->createHall($cinema, $seatType, 'Hall 2');

        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall1);

        $seatFromAnotherHall = $this->createSeat(
            $hall2,
            $seatType
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seatFromAnotherHall->id],
            ])
            ->assertSessionHasErrors('selected_seats');

        $this->assertDatabaseCount('bookings', 0);
    }

    // ==========================================
    // 5. RESERVED SEAT TESTS
    // ==========================================

    public function test_customer_cannot_book_already_confirmed_seat(): void
    {
        $customer = $this->createUserWithRole('customer');
        $anotherCustomer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $this->reserveSeat(
            $showtime,
            $anotherCustomer,
            $seat,
            'confirmed'
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertSessionHasErrors('selected_seats');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_cannot_book_seat_with_unexpired_pending_reservation(): void
    {
        $customer = $this->createUserWithRole('customer');
        $anotherCustomer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $this->reserveSeat(
            $showtime,
            $anotherCustomer,
            $seat,
            'pending',
            now()->addMinutes(5)
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertSessionHasErrors('selected_seats');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_customer_can_book_seat_after_pending_reservation_expires(): void
    {
        $customer = $this->createUserWithRole('customer');
        $anotherCustomer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $this->reserveSeat(
            $showtime,
            $anotherCustomer,
            $seat,
            'pending',
            now()->subMinute()
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertRedirect(route('bookings.seats', $showtime))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_customer_can_book_seat_after_cancelled_reservation(): void
    {
        $customer = $this->createUserWithRole('customer');
        $anotherCustomer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $this->reserveSeat(
            $showtime,
            $anotherCustomer,
            $seat,
            'cancelled'
        );

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertRedirect(route('bookings.seats', $showtime))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('bookings', 2);
    }

    // ==========================================
    // 6. TICKET PRICING TESTS
    // ==========================================

    public function test_weekday_booking_uses_base_seat_price(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType('Standard', 3.00);
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $weekday = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        $showtime = $this->createShowtime(
            $movie,
            $hall,
            $weekday
        );

        $seat = $this->createSeat($hall, $seatType);

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertRedirect(route('bookings.seats', $showtime));

        $booking = Booking::firstOrFail();

        $this->assertEquals(3.00, (float) $booking->total_amount);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
            'ticket_price' => 3.00,
        ]);
    }

    public function test_weekend_booking_adds_one_dollar_surcharge_per_seat(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType('Standard', 3.00);
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $weekend = Carbon::now()->next(Carbon::SATURDAY)->toDateString();

        $showtime = $this->createShowtime(
            $movie,
            $hall,
            $weekend
        );

        $seat1 = $this->createSeat($hall, $seatType, 'A', 1);
        $seat2 = $this->createSeat($hall, $seatType, 'A', 2);

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [
                    $seat1->id,
                    $seat2->id,
                ],
            ])
            ->assertRedirect(route('bookings.seats', $showtime));

        $booking = Booking::firstOrFail();

        // Each seat costs $3.00 + $1.00 weekend surcharge.
        // Two seats = $8.00.
        $this->assertEquals(8.00, (float) $booking->total_amount);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat1->id,
            'ticket_price' => 4.00,
        ]);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat2->id,
            'ticket_price' => 4.00,
        ]);
    }

    // ==========================================
    // 7. BOOKING CREATION TESTS
    // ==========================================

    public function test_successful_booking_creates_pending_booking_and_seat_price_snapshot(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType('Standard', 5.00);
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime(
            $movie,
            $hall,
            Carbon::now()->next(Carbon::MONDAY)->toDateString()
        );

        $seat1 = $this->createSeat($hall, $seatType, 'A', 1);
        $seat2 = $this->createSeat($hall, $seatType, 'A', 2);

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [
                    $seat1->id,
                    $seat2->id,
                ],
            ])
            ->assertRedirect(route('bookings.seats', $showtime))
            ->assertSessionHas(
                'success',
                'Your seats have been temporarily reserved for 10 minutes.'
            );

        $booking = Booking::firstOrFail();

        // Check booking ownership and showtime.
        $this->assertSame($customer->id, $booking->user_id);
        $this->assertSame($showtime->id, $booking->showtime_id);

        // Check booking status.
        $this->assertSame('pending', $booking->booking_status);
        $this->assertSame('pending', $booking->payment_status);
        $this->assertSame('demo', $booking->payment_method);

        // Two weekday seats at $5.00 each.
        $this->assertEquals(10.00, (float) $booking->total_amount);

        // Check booking reference format.
        $this->assertStringStartsWith(
            'CB-',
            $booking->booking_reference
        );

        // Check that both selected seats were saved.
        $this->assertDatabaseCount('booking_seats', 2);

        // Check saved ticket price snapshots.
        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat1->id,
            'ticket_price' => 5.00,
        ]);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat2->id,
            'ticket_price' => 5.00,
        ]);
    }

    public function test_new_booking_expires_after_ten_minutes(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $beforeBooking = now();

        $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ])
            ->assertRedirect(route('bookings.seats', $showtime));

        $afterBooking = now();

        $booking = Booking::firstOrFail();

        $this->assertNotNull($booking->expires_at);

        // The expiration should be approximately 10 minutes after creation.
        $this->assertTrue(
            $booking->expires_at->between(
                $beforeBooking->copy()->addMinutes(10)->startOfSecond(),
                $afterBooking->copy()->addMinutes(10)->startOfSecond()
            )
        );
    }
}
