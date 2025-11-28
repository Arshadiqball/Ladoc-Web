<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Create a new booking
     */
    public function createBooking(User $user, Event $event, array $data)
    {
        return DB::transaction(function () use ($user, $event, $data) {
            // Check availability
            if ($event->bookings()->count() >= $event->capacity) {
                throw new \Exception('Event is fully booked.');
            }

            // Create booking
            $booking = Booking::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'guests' => $data['guests'] ?? 1,
                'status' => 'pending',
                'total_amount' => $event->price * ($data['guests'] ?? 1),
            ]);

            // Send confirmation email
            // Mail::to($user->email)->send(new BookingConfirmationMail($booking));

            return $booking;
        });
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking(Booking $booking)
    {
        // Check cancellation policy
        if ($booking->event->start_date->isBefore(now()->addHours(24))) {
            throw new \Exception('Cannot cancel booking less than 24 hours before event.');
        }

        $booking->update(['status' => 'cancelled']);

        // Send cancellation email
        // Mail::to($booking->user->email)->send(new BookingCancellationMail($booking));

        return $booking;
    }

    /**
     * Get user's upcoming bookings
     */
    public function getUserUpcomingBookings(User $user)
    {
        return $user->bookings()
            ->with(['event.venue'])
            ->whereHas('event', function ($query) {
                $query->where('start_date', '>=', now());
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
