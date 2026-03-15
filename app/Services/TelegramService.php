<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $chatId;
    protected string $apiUrl = 'https://api.telegram.org/bot';

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token', '');
        $this->chatId = config('services.telegram.chat_id', '');
    }

    public function isConfigured(): bool
    {
        return !empty($this->botToken) && !empty($this->chatId);
    }

    public function sendMessage(string $message, ?string $chatId = null): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('Telegram bot chưa được cấu hình. Vui lòng thêm TELEGRAM_BOT_TOKEN và TELEGRAM_CHAT_ID vào .env');
            return false;
        }

        try {
            $response = Http::post("{$this->apiUrl}{$this->botToken}/sendMessage", [
                'chat_id' => $chatId ?? $this->chatId,
                'text' => $message,
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
            return false;
        }
    }

    public function sendBookingCreated(array $data): bool
    {
        $message = "🏨 <b>ĐƠN HÀNG MỚI #{$data['booking_code']}</b>\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: <b>{$data['guest_name']}</b>\n"
            . "📱 SĐT: {$data['guest_phone']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']} ({$data['nights']} đêm)\n"
            . "💰 Tổng: <b>" . number_format($data['total_pay']) . "đ</b>\n"
            . "━━━━━━━━━━━━━━━\n"
            . "⏰ Chờ xác nhận\n"
            . "🔗 <a href=\"{$data['admin_url']}\">Xem chi tiết</a>";

        return $this->sendMessage($message);
    }

    public function sendBookingConfirmed(array $data): bool
    {
        $message = "✅ <b>ĐÃ XÁC NHẬN #{$data['booking_code']}</b>\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: {$data['guest_name']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']}\n"
            . "💰 Tổng: " . number_format($data['total_pay']) . "đ\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👨‍💼 Xác nhận bởi: {$data['confirmed_by']}";

        return $this->sendMessage($message);
    }

    public function sendBookingCancelled(array $data): bool
    {
        $message = "❌ <b>ĐÃ HUỶ #{$data['booking_code']}</b>\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: {$data['guest_name']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']}\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👨‍💼 Huỷ bởi: {$data['cancelled_by']}";

        return $this->sendMessage($message);
    }
}
