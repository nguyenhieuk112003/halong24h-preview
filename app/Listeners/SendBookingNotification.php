<?php

namespace App\Listeners;

use App\Events\BookingCancelled;
use App\Events\BookingConfirmed;
use App\Events\BookingCreated;
use App\Services\TelegramService;
use App\Services\ZaloService;

class SendBookingNotification
{
    public function __construct(
        protected TelegramService $telegram,
        protected ZaloService $zalo,
    ) {}

    protected function buildBookingData($booking): array
    {
        return [
            'booking_code' => $booking->booking_code,
            'guest_name' => $booking->guest_name,
            'guest_phone' => $booking->guest_phone ?? '',
            'room_name' => $booking->room->localized_name ?? $booking->room->name_vi,
            'check_in' => date('d/m/Y', strtotime($booking->check_in)),
            'check_out' => date('d/m/Y', strtotime($booking->check_out)),
            'nights' => $booking->detail->nights ?? 0,
            'total_pay' => $booking->detail->total_pay ?? 0,
            'admin_url' => url("/admin/bookings/{$booking->id}"),
        ];
    }

    public function handleBookingCreated(BookingCreated $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);

        // Gửi Telegram
        $this->telegram->sendBookingCreated($data);

        // Gửi Zalo OA
        $this->zalo->sendBookingCreated($data);
    }

    public function handleBookingConfirmed(BookingConfirmed $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);
        $data['confirmed_by'] = auth()->user()->name ?? 'Admin';

        $this->telegram->sendBookingConfirmed($data);
        $this->zalo->sendBookingConfirmed($data);
    }

    public function handleBookingCancelled(BookingCancelled $event): void
    {
        $booking = $event->booking->load(['room', 'detail']);
        $data = $this->buildBookingData($booking);
        $data['cancelled_by'] = auth()->user()->name ?? 'Admin';

        $this->telegram->sendBookingCancelled($data);
        $this->zalo->sendBookingCancelled($data);
    }
}
