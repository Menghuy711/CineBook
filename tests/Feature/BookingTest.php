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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ]);

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking))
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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ]);

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking))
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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ]);

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking));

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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [
                    $seat1->id,
                    $seat2->id,
                ],
            ]);

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking));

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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [
                    $seat1->id,
                    $seat2->id,
                ],
            ]);

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking))
            ->assertSessionHas(
                'success',
                'Your seats have been temporarily reserved for 10 minutes.'
            );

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

        $response = $this->actingAs($customer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ]);

        $afterBooking = now();

        $booking = Booking::where('user_id', $customer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $response->assertRedirect(route('bookings.payment', $booking));

        $this->assertNotNull($booking->expires_at);

        // The expiration should be approximately 10 minutes after creation.
        $this->assertTrue(
            $booking->expires_at->between(
                $beforeBooking->copy()->addMinutes(10)->startOfSecond(),
                $afterBooking->copy()->addMinutes(10)->startOfSecond()
            )
        );
    }

    public function test_customer_can_expire_an_expired_pending_booking(): void
    {
        $customer = $this->createUserWithRole('customer');

        // Create the required showtime data
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = $this->createShowtime($movie, $hall);

        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->subMinute()
        );

        $this->actingAs($customer);

        $response = $this->postJson(
            route('bookings.expire', $booking)
        );

        $response->assertOk()
            ->assertJson([
                'status' => 'expired',
            ]);

        $booking->refresh();

        $this->assertEquals('expired', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);
        // The booking history and selected seat must remain in the database.
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'booking_status' => 'expired',
        ]);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_customer_cannot_expire_a_pending_booking_before_expiration_time(): void
    {
        $customer = $this->createUserWithRole('customer');

        // Create the required showtime data.
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = $this->createShowtime($movie, $hall);

        // Create a pending booking that expires in 10 minutes.
        $booking = $this->createBooking(
            $showtime,
            $customer,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $this->actingAs($customer);

        $response = $this->postJson(
            route('bookings.expire', $booking)
        );

        // Laravel should reject the early expiration request.
        $response->assertStatus(409)
            ->assertJson([
                'status' => 'pending',
            ]);

        $booking->refresh();

        // The booking must remain pending.
        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);
    }
    public function test_customer_cannot_expire_another_customers_booking(): void
    {
        $customerA = $this->createUserWithRole('customer');
        $customerB = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = $this->createShowtime($movie, $hall);

        // Customer A owns this expired booking.
        $booking = $this->createBooking(
            $showtime,
            $customerA,
            'pending',
            Carbon::now()->subMinute()
        );

        // Customer B attempts to expire Customer A's booking.
        $response = $this->actingAs($customerB)
            ->postJson(route('bookings.expire', $booking));

        $response->assertForbidden();

        // The booking must remain unchanged.
        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);
    }

    public function test_guest_cannot_expire_a_booking(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'pending',
            Carbon::now()->subMinute()
        );

        $response = $this->postJson(
            route('bookings.expire', $booking)
        );

        $response->assertUnauthorized();
    }

    public function test_admin_cannot_expire_a_customers_booking(): void
    {
        $customer = $this->createUserWithRole('customer');
        $admin = $this->createUserWithRole('admin');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'pending',
            Carbon::now()->subMinute()
        );

        $response = $this->actingAs($admin)
            ->postJson(route('bookings.expire', $booking));

        $response->assertForbidden();

        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);
    }

    public function test_confirmed_booking_cannot_be_expired(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'confirmed',
            Carbon::now()->subMinute()
        );
        $booking->update(['payment_status' => 'paid']);

        $response = $this->actingAs($customer)
            ->postJson(route('bookings.expire', $booking));

        $response->assertStatus(409)
            ->assertJson([
                'status' => 'confirmed',
            ]);

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);
    }

    // ==========================================
    // 8. PAYMENT PAGE TESTS
    // ==========================================

    public function test_customer_can_access_active_pending_booking_payment_page(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customer)
            ->get(route('bookings.payment', $booking));

        $response->assertOk()
            ->assertViewIs('customer.bookings.payment');
    }

    public function test_customer_cannot_access_another_customers_payment_page(): void
    {
        $customerA = $this->createUserWithRole('customer');
        $customerB = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customerA,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customerB)
            ->get(route('bookings.payment', $booking));

        $response->assertForbidden();
    }

    public function test_expired_pending_booking_payment_page_marks_expired_and_redirects(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->subMinute()
        );

        $response = $this->actingAs($customer)
            ->get(route('bookings.payment', $booking));

        $response->assertRedirect(route('bookings.seats', $booking->showtime_id));

        $booking->refresh();

        $this->assertEquals('expired', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_pending_booking_with_null_expires_at_is_marked_expired_and_redirected(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'pending',
            null
        );

        $response = $this->actingAs($customer)
            ->get(route('bookings.payment', $booking));

        $response->assertRedirect(route('bookings.seats', $booking->showtime_id));

        $booking->refresh();

        $this->assertEquals('expired', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);
    }

    public function test_confirmed_booking_cannot_access_payment_page(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        $booking = $this->createBooking(
            $showtime,
            $customer,
            'confirmed',
            Carbon::now()->addMinutes(10)
        );
        $booking->update(['payment_status' => 'paid']);

        $response = $this->actingAs($customer)
            ->get(route('bookings.payment', $booking));

        $response->assertNotFound();

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);
    }

    // ==========================================
    // 9. DEMO PAYMENT TESTS
    // ==========================================

    public function test_customer_can_complete_successful_demo_payment(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $response->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas(
                'success',
                'Demo payment successful! Your booking is confirmed.'
            );

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_customer_can_simulate_failed_demo_payment(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customer)
            ->post(route('bookings.fail', $booking));

        $response->assertRedirect(route('bookings.seats', $booking->showtime_id))
            ->assertSessionHas(
                'error',
                'Demo payment failed. Your reservation has been cancelled. Please try booking again.'
            );

        $booking->refresh();

        $this->assertEquals('cancelled', $booking->booking_status);
        $this->assertEquals('failed', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_customer_cannot_pay_for_an_expired_booking(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->subMinute()
        );

        $response = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $response->assertRedirect(route('bookings.seats', $booking->showtime_id))
            ->assertSessionHas(
                'error',
                'Your reservation has expired. Please select your seats again.'
            );

        $booking->refresh();

        $this->assertEquals('expired', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_customer_cannot_fail_an_expired_booking(): void
    {
        $customer = $this->createUserWithRole('customer');
        $anotherCustomer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->subMinute()
        );

        $response = $this->actingAs($customer)
            ->post(route('bookings.fail', $booking));

        $response->assertRedirect(route('bookings.seats', $booking->showtime_id))
            ->assertSessionHas(
                'error',
                'Your reservation has expired. Please select your seats again.'
            );

        $booking->refresh();

        $this->assertEquals('expired', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);

        // Verify the released seat can be booked again by another customer.
        $rebookResponse = $this->actingAs($anotherCustomer)
            ->post(route('bookings.store', $showtime), [
                'selected_seats' => [$seat->id],
            ]);

        $newBooking = Booking::where('user_id', $anotherCustomer->id)
            ->where('showtime_id', $showtime->id)
            ->latest('id')
            ->firstOrFail();

        $rebookResponse->assertRedirect(route('bookings.payment', $newBooking))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_customer_cannot_pay_another_customers_booking(): void
    {
        $customerA = $this->createUserWithRole('customer');
        $customerB = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customerA,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customerB)
            ->post(route('bookings.pay', $booking));

        $response->assertForbidden();

        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_customer_cannot_fail_another_customers_booking(): void
    {
        $customerA = $this->createUserWithRole('customer');
        $customerB = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customerA,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customerB)
            ->post(route('bookings.fail', $booking));

        $response->assertForbidden();

        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_guest_cannot_pay_for_a_booking(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->post(route('bookings.pay', $booking));

        $response->assertRedirect(route('login'));

        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_guest_cannot_fail_a_booking(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->post(route('bookings.fail', $booking));

        $response->assertRedirect(route('login'));

        $booking->refresh();

        $this->assertEquals('pending', $booking->booking_status);
        $this->assertEquals('pending', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_duplicate_payment_request_cannot_process_booking_twice(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $firstResponse = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $firstResponse->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas(
                'success',
                'Demo payment successful! Your booking is confirmed.'
            );

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);

        $secondResponse = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $secondResponse->assertNotFound();

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);

        $this->assertDatabaseCount('booking_seats', 1);
    }

    public function test_confirmed_booking_cannot_be_paid_again(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'confirmed',
            Carbon::now()->addMinutes(10)
        );
        $booking->update(['payment_status' => 'paid']);

        $response = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $response->assertNotFound();

        $booking->refresh();

        $this->assertEquals('confirmed', $booking->booking_status);
        $this->assertEquals('paid', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    public function test_cancelled_booking_cannot_be_paid_again(): void
    {
        $customer = $this->createUserWithRole('customer');

        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'cancelled',
            Carbon::now()->addMinutes(10)
        );
        $booking->update(['payment_status' => 'failed']);

        $response = $this->actingAs($customer)
            ->post(route('bookings.pay', $booking));

        $response->assertNotFound();

        $booking->refresh();

        $this->assertEquals('cancelled', $booking->booking_status);
        $this->assertEquals('failed', $booking->payment_status);

        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_id' => $seat->id,
        ]);
    }

    // ==========================================
    // 10. DIGITAL TICKET & QR SCAN SIMULATION TESTS
    // ==========================================

    /**
     * Create a confirmed, paid booking with a QR token.
     */
    private function createIssuedTicket(
        Showtime $showtime,
        User $customer,
        Seat $seat,
        ?Carbon $collectedAt = null,
        ?string $qrToken = null
    ): Booking {
        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'confirmed',
            Carbon::now()->addMinutes(10)
        );

        $booking->update([
            'payment_status' => 'paid',
            'qr_token' => $qrToken ?? (string) \Illuminate\Support\Str::uuid(),
            'collected_at' => $collectedAt,
        ]);

        return $booking->fresh();
    }

    public function test_failed_scan_shows_error_dialog_and_does_not_collect_ticket(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->createIssuedTicket($showtime, $customer, $seat);

        $response = $this->actingAs($customer)
            ->followingRedirects()
            ->post(route('bookings.ticket.scan-fail', $booking));

        $response->assertOk()
            ->assertViewIs('customer.bookings.ticket')
            ->assertSee('QR Scan Failed')
            ->assertSee('Your ticket is still valid. It has not been collected. Please try again.')
            ->assertSee('Try Again')
            ->assertSee('data-close-dialog', false)
            ->assertSee('Not Collected')
            ->assertSee('Successful Scan')
            ->assertSee('Failed Scan')
            ->assertSee('<svg', false);

        $booking->refresh();
        $this->assertNull($booking->collected_at);
    }

    public function test_failed_scan_sets_session_flag_and_redirects_to_digital_ticket(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->createIssuedTicket($showtime, $customer, $seat);

        $response = $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-fail', $booking));

        $response->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('scan_dialog', 'failed')
            ->assertSessionMissing('success')
            ->assertSessionMissing('error');

        $this->assertNull($booking->fresh()->collected_at);
    }

    public function test_successful_scan_saves_collected_at_and_shows_success_dialog(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->createIssuedTicket($showtime, $customer, $seat);

        $this->assertNull($booking->collected_at);

        $response = $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $booking));

        $response->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('scan_dialog', 'success')
            ->assertSessionMissing('success')
            ->assertSessionMissing('error');

        $booking->refresh();
        $this->assertNotNull($booking->collected_at);

        $ticketResponse = $this->actingAs($customer)
            ->withSession(['scan_dialog' => 'success'])
            ->get(route('bookings.ticket', $booking));

        $ticketResponse->assertOk()
            ->assertSee('Ticket Collected Successfully!')
            ->assertSee('Your ticket has been collected successfully.')
            ->assertSee('Done')
            ->assertSee('href="' . route('bookings.my-tickets') . '"', false)
            ->assertSee('data-close-dialog', false)
            ->assertSee('Collected')
            ->assertDontSee('Successful Scan')
            ->assertDontSee('Failed Scan');
    }

    public function test_already_collected_ticket_cannot_be_collected_again(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $originalCollectedAt = Carbon::now()->subMinutes(15)->startOfSecond();
        $booking = $this->createIssuedTicket($showtime, $customer, $seat, $originalCollectedAt);

        $response = $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $booking));

        $response->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('error', 'This ticket has already been collected.')
            ->assertSessionMissing('scan_dialog');

        $booking->refresh();
        $this->assertTrue($originalCollectedAt->equalTo($booking->collected_at));
    }

    public function test_failed_scan_on_already_collected_ticket_does_not_show_uncollected_dialog(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $originalCollectedAt = Carbon::now()->subMinutes(10)->startOfSecond();
        $booking = $this->createIssuedTicket($showtime, $customer, $seat, $originalCollectedAt);

        $response = $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-fail', $booking));

        $response->assertRedirect(route('bookings.ticket', $booking))
            ->assertSessionHas('error', 'This ticket has already been collected.')
            ->assertSessionMissing('scan_dialog');

        $this->assertTrue($originalCollectedAt->equalTo($booking->fresh()->collected_at));
    }

    public function test_payment_redirect_does_not_show_ticket_collected_dialog(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->reserveSeat(
            $showtime,
            $customer,
            $seat,
            'pending',
            Carbon::now()->addMinutes(10)
        );

        $response = $this->actingAs($customer)
            ->followingRedirects()
            ->post(route('bookings.pay', $booking));

        $response->assertOk()
            ->assertSee('Demo payment successful! Your booking is confirmed.')
            ->assertDontSee('Ticket Collected Successfully!')
            ->assertSee('Successful Scan')
            ->assertSee('Failed Scan');
    }

    public function test_customer_cannot_scan_or_view_another_customers_ticket(): void
    {
        $customerA = $this->createUserWithRole('customer');
        $customerB = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->createIssuedTicket($showtime, $customerA, $seat);

        $this->actingAs($customerB)
            ->get(route('bookings.ticket', $booking))
            ->assertForbidden();

        $this->actingAs($customerB)
            ->post(route('bookings.ticket.scan-success', $booking))
            ->assertForbidden();

        $this->actingAs($customerB)
            ->post(route('bookings.ticket.scan-fail', $booking))
            ->assertForbidden();

        $this->assertNull($booking->fresh()->collected_at);
    }

    public function test_guest_and_admin_cannot_access_protected_ticket_routes(): void
    {
        $customer = $this->createUserWithRole('customer');
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);
        $seat = $this->createSeat($hall, $seatType);

        $booking = $this->createIssuedTicket($showtime, $customer, $seat);

        $this->get(route('bookings.my-tickets'))->assertRedirect(route('login'));
        $this->get(route('bookings.ticket', $booking))->assertRedirect(route('login'));
        $this->post(route('bookings.ticket.scan-success', $booking))->assertRedirect(route('login'));
        $this->post(route('bookings.ticket.scan-fail', $booking))->assertRedirect(route('login'));

        $this->actingAs($admin)->get(route('bookings.my-tickets'))->assertForbidden();
        $this->actingAs($admin)->get(route('bookings.ticket', $booking))->assertForbidden();
        $this->actingAs($admin)->post(route('bookings.ticket.scan-success', $booking))->assertForbidden();
        $this->actingAs($admin)->post(route('bookings.ticket.scan-fail', $booking))->assertForbidden();

        $this->assertNull($booking->fresh()->collected_at);
    }

    public function test_invalid_or_unpaid_bookings_cannot_be_collected(): void
    {
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();
        $showtime = $this->createShowtime($movie, $hall);

        // 1. Pending / unpaid booking
        $pendingBooking = $this->createBooking($showtime, $customer, 'pending', Carbon::now()->addMinutes(10));
        $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $pendingBooking))
            ->assertNotFound();
        $this->assertNull($pendingBooking->fresh()->collected_at);

        // 2. Cancelled / failed payment booking
        $cancelledBooking = $this->createBooking($showtime, $customer, 'cancelled', Carbon::now()->addMinutes(10));
        $cancelledBooking->update(['payment_status' => 'failed']);
        $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $cancelledBooking))
            ->assertNotFound();
        $this->assertNull($cancelledBooking->fresh()->collected_at);

        // 3. Confirmed & paid booking WITHOUT qr_token
        $noTokenBooking = $this->createBooking($showtime, $customer, 'confirmed', Carbon::now()->addMinutes(10));
        $noTokenBooking->update(['payment_status' => 'paid', 'qr_token' => null]);
        $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $noTokenBooking))
            ->assertNotFound();
        $this->assertNull($noTokenBooking->fresh()->collected_at);

        // 4. Expired booking
        $expiredBooking = $this->createBooking($showtime, $customer, 'expired', Carbon::now()->subMinute());
        $this->actingAs($customer)
            ->post(route('bookings.ticket.scan-success', $expiredBooking))
            ->assertNotFound();
        $this->assertNull($expiredBooking->fresh()->collected_at);
    }

    // ==========================================
    // 11. MY TICKETS CATEGORY TESTS
    // ==========================================

    public function test_my_tickets_separates_upcoming_and_history_using_collected_at(): void
    {
        $customer = $this->createUserWithRole('customer');
        $otherCustomer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);

        $upcomingMovie = $this->createMovie('Dune Part Two');
        $historyMovie = $this->createMovie('Oppenheimer');
        $otherMovie = $this->createMovie('Secret Movie');

        $showtime = $this->createShowtime($upcomingMovie, $hall);
        $historyShowtime = $this->createShowtime($historyMovie, $hall, today()->addDays(3)->toDateString());
        $otherShowtime = $this->createShowtime($otherMovie, $hall, today()->addDays(4)->toDateString());

        $seat1 = $this->createSeat($hall, $seatType, 'A', 1);
        $seat2 = $this->createSeat($hall, $seatType, 'A', 2);
        $seat3 = $this->createSeat($hall, $seatType, 'A', 3);

        $upcomingBooking = $this->createIssuedTicket($showtime, $customer, $seat1, null);
        $historyBooking = $this->createIssuedTicket($historyShowtime, $customer, $seat2, Carbon::now()->subHour());
        $otherBooking = $this->createIssuedTicket($otherShowtime, $otherCustomer, $seat3, null);

        // Unpaid booking must not appear in either category.
        $pendingBooking = $this->createBooking($showtime, $customer, 'pending', Carbon::now()->addMinutes(10));

        $response = $this->actingAs($customer)
            ->get(route('bookings.my-tickets'));

        $response->assertOk()
            ->assertViewIs('customer.bookings.index')
            ->assertViewHas('upcomingTickets', function ($tickets) use ($upcomingBooking, $historyBooking, $otherBooking, $pendingBooking) {
                return $tickets->contains('id', $upcomingBooking->id)
                    && ! $tickets->contains('id', $historyBooking->id)
                    && ! $tickets->contains('id', $otherBooking->id)
                    && ! $tickets->contains('id', $pendingBooking->id);
            })
            ->assertViewHas('historyTickets', function ($tickets) use ($upcomingBooking, $historyBooking, $otherBooking, $pendingBooking) {
                return $tickets->contains('id', $historyBooking->id)
                    && ! $tickets->contains('id', $upcomingBooking->id)
                    && ! $tickets->contains('id', $otherBooking->id)
                    && ! $tickets->contains('id', $pendingBooking->id);
            })
            ->assertSee('Upcoming')
            ->assertSee('History')
            ->assertSee('Dune Part Two')
            ->assertSee('Oppenheimer')
            ->assertDontSee('Secret Movie');
    }

    public function test_my_tickets_shows_empty_states_when_categories_are_empty(): void
    {
        $customer = $this->createUserWithRole('customer');

        $response = $this->actingAs($customer)
            ->get(route('bookings.my-tickets'));

        $response->assertOk()
            ->assertSee('No Upcoming Tickets')
            ->assertSee('No Ticket History');
    }
}
