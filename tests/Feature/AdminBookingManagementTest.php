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
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBookingManagementTest extends TestCase
{
    use RefreshDatabase;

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

    private function createBookingFixture(
        string $bookingStatus = 'confirmed',
        string $paymentStatus = 'paid',
        ?Carbon $collectedAt = null,
        ?Carbon $expiresAt = null
    ): array {
        $customer = $this->createUserWithRole('customer');

        $cinema = Cinema::create([
            'name' => 'Legend Cinema',
            'address' => 'Street 123',
            'city' => 'Phnom Penh',
            'phone' => '012345678',
            'opening_time' => '09:00',
            'closing_time' => '23:00',
            'google_map_link' => 'https://maps.google.com',
        ]);

        $seatType = SeatType::firstOrCreate(
            ['name' => 'Standard'],
            ['base_price' => 3.00]
        );

        $hall = Hall::create([
            'cinema_id' => $cinema->id,
            'seat_type_id' => $seatType->id,
            'name' => 'Hall 1',
            'screening_format' => '2D',
        ]);

        $movie = Movie::create([
            'title' => 'Interstellar',
            'description' => 'A test movie.',
            'genre' => 'Sci-Fi',
            'duration' => 169,
            'release_date' => '2026-12-01',
        ]);

        $showtime = Showtime::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'show_date' => today()->addDays(2)->toDateString(),
            'start_time' => '18:00',
            'status' => 'scheduled',
        ]);

        $seat = Seat::create([
            'hall_id' => $hall->id,
            'seat_type_id' => $seatType->id,
            'seat_row' => 'A',
            'seat_number' => 1,
            'status' => 'active',
        ]);

        $booking = Booking::create([
            'booking_reference' => 'CB-' . strtoupper(Str::random(10)),
            'user_id' => $customer->id,
            'showtime_id' => $showtime->id,
            'total_amount' => 3.00,
            'booking_status' => $bookingStatus,
            'payment_status' => $paymentStatus,
            'payment_method' => 'demo',
            'expires_at' => $expiresAt ?? now()->addMinutes(10),
            'qr_token' => $paymentStatus === 'paid' ? (string) Str::uuid() : null,
            'collected_at' => $collectedAt,
        ]);

        $booking->bookingSeats()->create([
            'seat_id' => $seat->id,
            'ticket_price' => 3.00,
        ]);

        return compact('customer', 'cinema', 'seatType', 'hall', 'movie', 'showtime', 'seat', 'booking');
    }

    // ==========================================
    // 1. ACCESS CONTROL TESTS
    // ==========================================

    public function test_guest_cannot_access_admin_booking_routes(): void
    {
        $fixture = $this->createBookingFixture();
        $booking = $fixture['booking'];

        $this->get(route('admin.bookings.index'))->assertRedirect(route('login'));
        $this->get(route('admin.bookings.show', $booking))->assertRedirect(route('login'));
        $this->post(route('admin.bookings.cancel', $booking))->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_booking_routes(): void
    {
        $fixture = $this->createBookingFixture();
        $booking = $fixture['booking'];
        $customer = $fixture['customer'];

        $this->actingAs($customer)->get(route('admin.bookings.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.bookings.show', $booking))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.bookings.cancel', $booking))->assertForbidden();

        $this->assertSame('confirmed', $booking->fresh()->booking_status);
    }

    public function test_inactive_admin_cannot_access_admin_booking_routes(): void
    {
        $fixture = $this->createBookingFixture();
        $inactiveAdmin = $this->createUserWithRole('admin', 'inactive');

        $this->actingAs($inactiveAdmin)->get(route('admin.bookings.index'))->assertForbidden();
        $this->actingAs($inactiveAdmin)->get(route('admin.bookings.show', $fixture['booking']))->assertForbidden();
        $this->actingAs($inactiveAdmin)->post(route('admin.bookings.cancel', $fixture['booking']))->assertForbidden();
    }

    // ==========================================
    // 2. INDEX & EMPTY STATE TESTS
    // ==========================================

    public function test_admin_sees_empty_state_when_no_bookings_exist(): void
    {
        $admin = $this->createUserWithRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('No bookings yet')
            ->assertSee('0 Bookings');
    }

    public function test_admin_and_super_admin_can_view_booking_list_with_collection_status(): void
    {
        $admin = $this->createUserWithRole('admin');
        $superAdmin = $this->createUserWithRole('super_admin');
        $fixture = $this->createBookingFixture('confirmed', 'paid', null);
        $booking = $fixture['booking'];

        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_reference)
            ->assertSee('Interstellar')
            ->assertSee('Not Collected')
            ->assertSee('1 Booking')
            ->assertDontSee('1 Bookings')
            ->assertSee(route('admin.dashboard'), false);

        $booking->update(['collected_at' => now()]);

        $this->actingAs($superAdmin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_reference)
            ->assertSee('Collected')
            ->assertSee(route('super_admin.dashboard'), false);
    }

    // ==========================================
    // 3. CANCEL BUTTON VISIBILITY RULES
    // ==========================================

    public function test_cancel_button_shown_for_uncollected_pending_and_confirmed_bookings(): void
    {
        $admin = $this->createUserWithRole('admin');

        $pending = $this->createBookingFixture('pending', 'pending', null)['booking'];
        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $pending))
            ->assertOk()
            ->assertSee('Cancel Booking')
            ->assertSee('Not Collected');

        $confirmed = $this->createBookingFixture('confirmed', 'paid', null)['booking'];
        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $confirmed))
            ->assertOk()
            ->assertSee('Cancel Booking')
            ->assertSee('Not Collected');
    }

    public function test_cancel_button_hidden_for_collected_cancelled_and_expired_bookings(): void
    {
        $admin = $this->createUserWithRole('admin');

        $collectedPending = $this->createBookingFixture('pending', 'pending', now())['booking'];
        $collectedConfirmed = $this->createBookingFixture('confirmed', 'paid', now())['booking'];
        $cancelled = $this->createBookingFixture('cancelled', 'failed', null)['booking'];
        $expired = $this->createBookingFixture('expired', 'pending', null, now()->subMinute())['booking'];

        foreach ([$collectedPending, $collectedConfirmed, $cancelled, $expired] as $booking) {
            $this->actingAs($admin)
                ->get(route('admin.bookings.show', $booking))
                ->assertOk()
                ->assertDontSee('Cancel Booking');
        }
    }

    // ==========================================
    // 4. CANCELLATION & SEAT RELEASE TESTS
    // ==========================================

    public function test_admin_can_cancel_confirmed_booking_and_seat_is_released(): void
    {
        $admin = $this->createUserWithRole('admin');
        $otherCustomer = $this->createUserWithRole('customer');
        $fixture = $this->createBookingFixture('confirmed', 'paid', null);
        $booking = $fixture['booking'];
        $showtime = $fixture['showtime'];
        $seat = $fixture['seat'];

        $response = $this->actingAs($admin)
            ->post(route('admin.bookings.cancel', $booking));

        $response->assertRedirect(route('admin.bookings.show', $booking))
            ->assertSessionHas('success', 'Booking cancelled successfully.');

        $booking->refresh();
        $this->assertSame('cancelled', $booking->booking_status);
        $this->assertSame('paid', $booking->payment_status);

        // History is preserved.
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'booking_status' => 'cancelled']);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $booking->id, 'seat_id' => $seat->id]);

        // Released seat can now be booked again by another customer.
        $this->actingAs($otherCustomer)
            ->post(route('bookings.store', $showtime), ['selected_seats' => [$seat->id]])
            ->assertSessionHas('success');
    }

    public function test_super_admin_can_cancel_pending_booking(): void
    {
        $superAdmin = $this->createUserWithRole('super_admin');
        $booking = $this->createBookingFixture('pending', 'pending', null)['booking'];

        $this->actingAs($superAdmin)
            ->post(route('admin.bookings.cancel', $booking))
            ->assertRedirect(route('admin.bookings.show', $booking))
            ->assertSessionHas('success', 'Booking cancelled successfully.');

        $booking->refresh();
        $this->assertSame('cancelled', $booking->booking_status);
        $this->assertSame('pending', $booking->payment_status);
    }

    public function test_admin_cannot_cancel_collected_ticket(): void
    {
        $admin = $this->createUserWithRole('admin');
        $booking = $this->createBookingFixture('confirmed', 'paid', now())['booking'];

        $this->actingAs($admin)
            ->from(route('admin.bookings.show', $booking))
            ->post(route('admin.bookings.cancel', $booking))
            ->assertRedirect(route('admin.bookings.show', $booking))
            ->assertSessionHas('error', 'Collected tickets cannot be cancelled.');

        $this->assertSame('confirmed', $booking->fresh()->booking_status);
    }

    public function test_admin_cannot_cancel_already_cancelled_or_expired_booking(): void
    {
        $admin = $this->createUserWithRole('admin');
        $cancelled = $this->createBookingFixture('cancelled', 'failed', null)['booking'];
        $expired = $this->createBookingFixture('expired', 'pending', null, now()->subMinute())['booking'];

        $this->actingAs($admin)
            ->from(route('admin.bookings.show', $cancelled))
            ->post(route('admin.bookings.cancel', $cancelled))
            ->assertRedirect(route('admin.bookings.show', $cancelled))
            ->assertSessionHas('error', 'This booking cannot be cancelled.');

        $this->actingAs($admin)
            ->from(route('admin.bookings.show', $expired))
            ->post(route('admin.bookings.cancel', $expired))
            ->assertRedirect(route('admin.bookings.show', $expired))
            ->assertSessionHas('error', 'This booking cannot be cancelled.');

        $this->assertSame('cancelled', $cancelled->fresh()->booking_status);
        $this->assertSame('expired', $expired->fresh()->booking_status);
    }
}
