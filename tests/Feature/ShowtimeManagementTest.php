<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Cinema;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\SeatType;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShowtimeManagementTest extends TestCase
{
    use RefreshDatabase;

    // ----- CREATE TEST USER -----
    private function createUserWithRole(string $role, string $status = 'active'): User
    {
        return User::forceCreate([
            'name' => ucfirst(str_replace('_', ' ', $role)) . ' User',
            'email' => uniqid('user_') . '@example.com',
            'password' => 'password123',
            'role' => $role,
            'status' => $status,
        ]);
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
    private function createSeatType(string $name = 'Standard', float $basePrice = 3.00): SeatType
    {
        return SeatType::create([
            'name' => $name,
            'base_price' => $basePrice,
        ]);
    }

    // ----- CREATE TEST HALL -----
    private function createHall(
        Cinema $cinema,
        SeatType $seatType,
        string $name = 'Hall 1',
        string $format = '2D'
    ): Hall {
        return Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => $name,
            'screening_format' => $format,
        ]);
    }

    // ----- CREATE TEST MOVIE -----
    private function createMovie(string $title = 'Interstellar', int $duration = 120): Movie
    {
        return Movie::create([
            'title' => $title,
            'description' => 'A test movie description.',
            'genre' => 'Sci-Fi',
            'duration' => $duration,
            'release_date' => '2026-12-01',
        ]);
    }

    // ----- CREATE TEST BOOKING -----
    private function createBookingForShowtime(
        Showtime $showtime,
        User $customer,
        string $bookingStatus = 'confirmed',
        string $paymentStatus = 'paid'
    ): Booking {
        return Booking::create([
            'booking_reference' => uniqid('CB-'),
            'user_id' => $customer->id,
            'showtime_id' => $showtime->id,
            'total_amount' => 3.00,
            'booking_status' => $bookingStatus,
            'payment_status' => $paymentStatus,
            'payment_method' => 'demo',
        ]);
    }

    // ==========================================
    // 1. AUTHORIZATION TESTS
    // ==========================================

    public function test_guest_users_cannot_access_showtime_management_routes(): void
    {
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->get(route('showtimes.index'))->assertRedirect(route('login'));
        $this->get(route('showtimes.create'))->assertRedirect(route('login'));
        $this->post(route('showtimes.store'), [])->assertRedirect(route('login'));
        $this->get(route('showtimes.edit', $showtime))->assertRedirect(route('login'));
        $this->put(route('showtimes.update', $showtime), [])->assertRedirect(route('login'));
        $this->delete(route('showtimes.destroy', $showtime))->assertRedirect(route('login'));
    }

    public function test_customer_and_inactive_admin_cannot_access_showtime_management(): void
    {
        $customer = $this->createUserWithRole('customer');
        $inactiveAdmin = $this->createUserWithRole('admin', 'inactive');

        $this->actingAs($customer)
            ->get(route('showtimes.index'))
            ->assertForbidden();

        $this->actingAs($inactiveAdmin)
            ->get(route('showtimes.index'))
            ->assertForbidden();
    }

    public function test_authorized_admin_and_super_admin_can_access_showtime_management(): void
    {
        $admin = $this->createUserWithRole('admin');
        $superAdmin = $this->createUserWithRole('super_admin');

        $this->actingAs($admin)
            ->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('Showtime Management')
            ->assertSee('No showtimes yet')
            ->assertSee(route('admin.dashboard'));

        $this->actingAs($superAdmin)
            ->get(route('super_admin.dashboard'))
            ->assertOk()
            ->assertSee(route('showtimes.index'));

        $this->actingAs($superAdmin)
            ->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('Showtime Management')
            ->assertSee(route('super_admin.dashboard'));
    }

    // ==========================================
    // 2. CREATE & SCHEDULING CONFLICT TESTS
    // ==========================================

    public function test_admin_can_create_a_valid_showtime(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 120);

        $response = $this->actingAs($admin)->post(route('showtimes.store'), [
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'cancelled', // Should be ignored and forced to 'scheduled'.
        ]);

        $response->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime created successfully!');

        $showtime = Showtime::firstOrFail();

        $this->assertSame($movie->id, $showtime->movie_id);
        $this->assertSame($hall->id, $showtime->hall_id);
        $this->assertSame('2027-01-10', $showtime->show_date->format('Y-m-d'));
        $this->assertSame('10:00', substr($showtime->start_time, 0, 5));
        $this->assertSame('scheduled', $showtime->status);
    }

    public function test_same_hall_overlapping_showtimes_are_rejected(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movieA = $this->createMovie('Movie A', 120);
        $movieB = $this->createMovie('Movie B', 60);

        Showtime::create([
            'movie_id' => $movieA->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin)
            ->from(route('showtimes.create'))
            ->post(route('showtimes.store'), [
                'movie_id' => $movieB->id,
                'hall_id' => $hall->id,
                'show_date' => '2027-01-10',
                'start_time' => '11:30',
            ])
            ->assertRedirect(route('showtimes.create'))
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('showtimes', 1);
    }

    public function test_fifteen_minute_cleaning_interval_is_enforced_and_exact_gap_is_accepted(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movieA = $this->createMovie('Movie A', 120); // 10:00 -> 12:00 (+15m -> 12:15)
        $movieB = $this->createMovie('Movie B', 60);

        Showtime::create([
            'movie_id' => $movieA->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin);

        // 12:10 is inside the 15-minute cleaning buffer — rejected.
        $this->post(route('showtimes.store'), [
            'movie_id' => $movieB->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '12:10',
        ])->assertSessionHasErrors('start_time');

        // 12:14 is still 1 minute too early — rejected.
        $this->post(route('showtimes.store'), [
            'movie_id' => $movieB->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '12:14',
        ])->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('showtimes', 1);

        // 12:15 is exactly 15 minutes after 12:00 — accepted.
        $this->post(route('showtimes.store'), [
            'movie_id' => $movieB->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '12:15',
        ])->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime created successfully!');

        $this->assertDatabaseCount('showtimes', 2);
    }

    public function test_different_halls_can_have_simultaneous_showtimes(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall1 = $this->createHall($cinema, $seatType, 'Hall 1', '2D');
        $hall2 = $this->createHall($cinema, $seatType, 'Hall 2', 'IMAX');
        $movie = $this->createMovie('Movie A', 120);

        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall1->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin)
            ->post(route('showtimes.store'), [
                'movie_id' => $movie->id,
                'hall_id' => $hall2->id,
                'show_date' => '2027-01-10',
                'start_time' => '10:00',
            ])
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime created successfully!');

        $this->assertDatabaseCount('showtimes', 2);
    }

    public function test_cancelled_showtimes_do_not_block_scheduling(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 120);

        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-11',
            'start_time' => '15:00',
            'status' => 'cancelled',
        ]);

        $this->actingAs($admin)
            ->post(route('showtimes.store'), [
                'movie_id' => $movie->id,
                'hall_id' => $hall->id,
                'show_date' => '2027-01-11',
                'start_time' => '15:00',
            ])
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime created successfully!');

        $this->assertDatabaseCount('showtimes', 2);
    }

    // ==========================================
    // 3. MIDNIGHT SCHEDULING (BOTH DIRECTIONS)
    // ==========================================

    public function test_midnight_conflicts_are_detected_in_both_directions(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall1 = $this->createHall($cinema, $seatType, 'Hall 1', '2D');
        $hall2 = $this->createHall($cinema, $seatType, 'Hall 2', '3D');
        $lateMovie = $this->createMovie('Late Movie', 131); // 23:00 -> 01:11 (+15m -> 01:26)
        $nextMovie = $this->createMovie('Next Movie', 60);

        $this->actingAs($admin);

        // Direction 1: Previous night exists first, next morning tested.
        $this->post(route('showtimes.store'), [
            'movie_id' => $lateMovie->id,
            'hall_id' => $hall1->id,
            'show_date' => '2027-01-05',
            'start_time' => '23:00',
        ])->assertRedirect(route('showtimes.index'));

        $this->post(route('showtimes.store'), [
            'movie_id' => $nextMovie->id,
            'hall_id' => $hall1->id,
            'show_date' => '2027-01-06',
            'start_time' => '01:25',
        ])->assertSessionHasErrors('start_time');

        $this->post(route('showtimes.store'), [
            'movie_id' => $nextMovie->id,
            'hall_id' => $hall1->id,
            'show_date' => '2027-01-06',
            'start_time' => '01:26',
        ])->assertRedirect(route('showtimes.index'));

        // Direction 2 (reverse): Next morning exists first, previous night tested.
        Showtime::create([
            'movie_id' => $nextMovie->id,
            'hall_id' => $hall2->id,
            'show_date' => '2027-01-06',
            'start_time' => '01:26',
            'status' => 'scheduled',
        ]);

        // 23:01 + 131 min = Jan 6 01:12 (+15m = 01:27 > 01:26) — must be rejected.
        $this->post(route('showtimes.store'), [
            'movie_id' => $lateMovie->id,
            'hall_id' => $hall2->id,
            'show_date' => '2027-01-05',
            'start_time' => '23:01',
        ])->assertSessionHasErrors('start_time');

        // 23:00 + 131 min = Jan 6 01:11 (+15m = 01:26 == 01:26) — must be accepted.
        $this->post(route('showtimes.store'), [
            'movie_id' => $lateMovie->id,
            'hall_id' => $hall2->id,
            'show_date' => '2027-01-05',
            'start_time' => '23:00',
        ])->assertRedirect(route('showtimes.index'));

        $this->assertDatabaseCount('showtimes', 4);
    }

    // ==========================================
    // 4. DATE VALIDATION TESTS
    // ==========================================

    public function test_invalid_crafted_date_values_return_validation_errors_not_500(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 120);

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin);

        // Store with crafted date containing time.
        $this->from(route('showtimes.create'))
            ->post(route('showtimes.store'), [
                'movie_id' => $movie->id,
                'hall_id' => $hall->id,
                'show_date' => '2027-01-10 14:30',
                'start_time' => '15:00',
            ])
            ->assertRedirect(route('showtimes.create'))
            ->assertSessionHasErrors('show_date')
            ->assertSessionHasInput('show_date', '2027-01-10 14:30')
            ->assertSessionHasInput('start_time', '15:00');

        // Store with relative text date.
        $this->from(route('showtimes.create'))
            ->post(route('showtimes.store'), [
                'movie_id' => $movie->id,
                'hall_id' => $hall->id,
                'show_date' => 'tomorrow',
                'start_time' => '15:00',
            ])
            ->assertRedirect(route('showtimes.create'))
            ->assertSessionHasErrors('show_date');

        // Update with crafted date containing time.
        $this->from(route('showtimes.edit', $showtime))
            ->put(route('showtimes.update', $showtime), [
                'movie_id' => $movie->id,
                'hall_id' => $hall->id,
                'show_date' => '2027-01-10 14:30',
                'start_time' => '15:00',
            ])
            ->assertRedirect(route('showtimes.edit', $showtime))
            ->assertSessionHasErrors('show_date')
            ->assertSessionHasInput('show_date', '2027-01-10 14:30');

        $this->assertDatabaseCount('showtimes', 1);
    }

    // ==========================================
    // 5. UPDATE TESTS
    // ==========================================

    public function test_updating_showtime_with_conflict_is_rejected_and_self_update_is_allowed(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movieA = $this->createMovie('Movie A', 120); // 10:00 -> 12:00 (+15m -> 12:15)
        $movieB = $this->createMovie('Movie B', 60);

        $first = Showtime::create([
            'movie_id' => $movieA->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $second = Showtime::create([
            'movie_id' => $movieB->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '14:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin);

        // Moving second showtime into first showtime's 15-min cleaning buffer — rejected.
        $this->from(route('showtimes.edit', $second))
            ->put(route('showtimes.update', $second), [
                'movie_id' => $movieB->id,
                'hall_id' => $hall->id,
                'show_date' => '2027-01-10',
                'start_time' => '12:10',
            ])
            ->assertRedirect(route('showtimes.edit', $second))
            ->assertSessionHasErrors('start_time');

        $second->refresh();
        $this->assertSame('14:00', substr($second->start_time, 0, 5));

        // Saving the first showtime unchanged (self-exclusion) — accepted.
        $this->put(route('showtimes.update', $first), [
            'movie_id' => $movieA->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-10',
            'start_time' => '10:00',
        ])
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime updated successfully!');
    }

    public function test_showtime_with_bookings_cannot_be_rescheduled(): void
    {
        $admin = $this->createUserWithRole('admin');
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall1 = $this->createHall($cinema, $seatType, 'Hall 1', '2D');
        $hall2 = $this->createHall($cinema, $seatType, 'Hall 2', 'IMAX');
        $movieA = $this->createMovie('Movie A', 120);
        $movieB = $this->createMovie('Movie B', 90);

        $showtime = Showtime::create([
            'movie_id' => $movieA->id,
            'hall_id' => $hall1->id,
            'show_date' => '2027-01-12',
            'start_time' => '16:00',
            'status' => 'scheduled',
        ]);

        $this->createBookingForShowtime($showtime, $customer);

        $this->actingAs($admin)
            ->from(route('showtimes.edit', $showtime))
            ->put(route('showtimes.update', $showtime), [
                'movie_id' => $movieB->id,
                'hall_id' => $hall2->id,
                'show_date' => '2027-01-20',
                'start_time' => '18:00',
            ])
            ->assertRedirect(route('showtimes.edit', $showtime))
            ->assertSessionHasErrors('movie_id');

        $showtime->refresh();
        $this->assertSame($movieA->id, $showtime->movie_id);
        $this->assertSame($hall1->id, $showtime->hall_id);
        $this->assertSame('2027-01-12', $showtime->show_date->format('Y-m-d'));
        $this->assertSame('16:00', substr($showtime->start_time, 0, 5));
    }

    // ==========================================
    // 6. DELETE / CANCEL & N+1 QUERY TESTS
    // ==========================================

    public function test_deleting_showtime_without_bookings_permanently_deletes_it(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-30',
            'start_time' => '14:00',
            'status' => 'scheduled',
        ]);

        $this->actingAs($admin)
            ->delete(route('showtimes.destroy', $showtime))
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime deleted successfully!');

        $this->assertDatabaseMissing('showtimes', ['id' => $showtime->id]);
    }

    public function test_cancelling_showtime_with_bookings_preserves_history_and_hides_cancel_button(): void
    {
        $admin = $this->createUserWithRole('admin');
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie();

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-01-25',
            'start_time' => '18:00',
            'status' => 'scheduled',
        ]);

        $booking = $this->createBookingForShowtime($showtime, $customer);

        $this->actingAs($admin);

        // Before cancellation, index shows Cancel button with booking-aware confirmation text.
        $this->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('Cancel')
            ->assertSee('This showtime has bookings. Are you sure you want to cancel it? Booking history will be preserved.');

        // Cancel via destroy route.
        $this->delete(route('showtimes.destroy', $showtime))
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('success', 'Showtime cancelled successfully! Booking history has been preserved.');

        $this->assertDatabaseHas('showtimes', [
            'id' => $showtime->id,
            'status' => 'cancelled',
        ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'showtime_id' => $showtime->id,
        ]);

        // After cancellation, index does not render a Cancel form/button for the cancelled showtime.
        $this->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('Cancelled')
            ->assertDontSee('Are you sure you want to cancel it?');

        // Calling destroy again on the already-cancelled showtime returns an error message and preserves data.
        $this->delete(route('showtimes.destroy', $showtime))
            ->assertRedirect(route('showtimes.index'))
            ->assertSessionHas('error', 'This showtime is already cancelled.');

        $this->assertDatabaseHas('showtimes', [
            'id' => $showtime->id,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_showtime_index_does_not_generate_n_plus_one_booking_queries(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 90);

        for ($day = 1; $day <= 5; $day++) {
            Showtime::create([
                'movie_id' => $movie->id,
                'hall_id' => $hall->id,
                'show_date' => sprintf('2027-02-%02d', $day),
                'start_time' => '10:00',
                'status' => 'scheduled',
            ]);
        }

        $this->actingAs($admin);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get(route('showtimes.index'))->assertOk();

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $queriesTouchingBookings = array_filter(
            $queries,
            fn (array $query) => str_contains(strtolower($query['query']), 'bookings')
        );

        $separateBookingQueries = array_filter(
            $queries,
            fn (array $query) => str_starts_with(
                strtolower(ltrim($query['query'])),
                'select'
            ) && str_contains(strtolower($query['query']), 'from "bookings"')
                && ! str_contains(strtolower($query['query']), 'from "showtimes"')
        );

        // Exactly 1 query references bookings (the showtimes query using withExists subquery),
        // and 0 standalone N+1 queries select directly from bookings.
        $this->assertCount(1, $queriesTouchingBookings);
        $this->assertCount(0, $separateBookingQueries);
    }

    // ==========================================
    // 7. UI POLISH & ACCESSIBILITY TESTS
    // ==========================================

    public function test_index_shows_correct_singular_plural_wording_scroll_hint_and_dismissible_validation_alert(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 90);

        $this->actingAs($admin);

        // 0 showtimes: plural wording + scroll hint present (hidden on lg+).
        $this->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('0 Showtimes')
            ->assertSee('Showing 0 showtimes')
            ->assertSee('Swipe horizontally to view all showtime details')
            ->assertSee('lg:hidden', false);

        // 1 showtime: singular wording.
        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-03-01',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('1 Showtime')
            ->assertDontSee('1 Showtimes')
            ->assertSee('Showing 1 showtime')
            ->assertDontSee('Showing 1 showtimes');

        // 2 showtimes: plural wording.
        Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-03-02',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $this->get(route('showtimes.index'))
            ->assertOk()
            ->assertSee('2 Showtimes')
            ->assertSee('Showing 2 showtimes');

        // Validation error alert includes role="alert" and dismiss button when redirected with errors.
        $this->followingRedirects()
            ->from(route('showtimes.index'))
            ->post(route('showtimes.store'), [])
            ->assertOk()
            ->assertSee('id="validation-error-alert"', false)
            ->assertSee('role="alert"', false)
            ->assertSee('aria-label="Dismiss validation error message"', false)
            ->assertSee('type="button"', false);
    }

    public function test_edit_page_shows_booked_and_cancelled_warnings_only_when_relevant_and_admin_dashboard_uses_clock_icon(): void
    {
        $admin = $this->createUserWithRole('admin');
        $customer = $this->createUserWithRole('customer');
        $cinema = $this->createCinema();
        $seatType = $this->createSeatType();
        $hall = $this->createHall($cinema, $seatType);
        $movie = $this->createMovie('Movie A', 90);

        $normal = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-03-05',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);

        $booked = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-03-06',
            'start_time' => '10:00',
            'status' => 'scheduled',
        ]);
        $this->createBookingForShowtime($booked, $customer);

        $cancelled = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => '2027-03-07',
            'start_time' => '10:00',
            'status' => 'cancelled',
        ]);

        $this->actingAs($admin);

        // Normal unbooked scheduled showtime: no warnings.
        $this->get(route('showtimes.edit', $normal))
            ->assertOk()
            ->assertDontSee('Existing Bookings Found')
            ->assertDontSee('Showtime Cancelled')
            ->assertSee('appearance-none', false)
            ->assertSee('pr-10', false);

        // Booked scheduled showtime: booked warning only.
        $this->get(route('showtimes.edit', $booked))
            ->assertOk()
            ->assertSee('Existing Bookings Found')
            ->assertDontSee('Showtime Cancelled');

        // Cancelled unbooked showtime: cancelled warning only.
        $this->get(route('showtimes.edit', $cancelled))
            ->assertOk()
            ->assertSee('Showtime Cancelled')
            ->assertDontSee('Existing Bookings Found');

        // Admin dashboard uses clock emoji for Showtime Management and keeps film emoji for Movie Management.
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('🎬')
            ->assertSee('🕒')
            ->assertSee(route('showtimes.index'));
    }
}
