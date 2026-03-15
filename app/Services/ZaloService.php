<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZaloService
{
    protected string $accessToken;
    protected array $teamUserIds;
    protected string $oaApiUrl = 'https://openapi.zalo.me/v3.0/oa/message/cs';

    public function __construct()
    {
        $this->accessToken = config('services.zalo.oa_access_token', '');
        $this->teamUserIds = array_filter(
            explode(',', config('services.zalo.team_user_ids', ''))
        );
    }

    public function isConfigured(): bool
    {
        return !empty($this->accessToken) && !empty($this->teamUserIds);
    }

    /**
     * Gửi tin nhắn text đến 1 user qua Zalo OA
     */
    public function sendToUser(string $userId, string $message): bool
    {
        try {
            $response = Http::withHeaders([
                'access_token' => $this->accessToken,
                'Content-Type' => 'application/json',
            ])->post($this->oaApiUrl, [
                'recipient' => [
                    'user_id' => $userId,
                ],
                'message' => [
                    'text' => $message,
                ],
            ]);

            $data = $response->json();

            if (($data['error'] ?? -1) === 0) {
                return true;
            }

            Log::error('Zalo OA API error: ' . json_encode($data));
            return false;
        } catch (\Exception $e) {
            Log::error('Zalo notification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Gửi tin nhắn đến tất cả thành viên team
     */
    public function sendToTeam(string $message): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('Zalo OA chưa được cấu hình. Thêm ZALO_OA_ACCESS_TOKEN và ZALO_TEAM_USER_IDS vào .env');
            return false;
        }

        $success = false;

        foreach ($this->teamUserIds as $userId) {
            $userId = trim($userId);
            if ($this->sendToUser($userId, $message)) {
                $success = true;
            }
        }

        return $success;
    }

    public function sendBookingCreated(array $data): bool
    {
        $message = "🏨 ĐƠN HÀNG MỚI #{$data['booking_code']}\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: {$data['guest_name']}\n"
            . "📱 SĐT: {$data['guest_phone']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']} ({$data['nights']} đêm)\n"
            . "💰 Tổng: " . number_format($data['total_pay']) . "đ\n"
            . "━━━━━━━━━━━━━━━\n"
            . "⏰ Chờ xác nhận";

        return $this->sendToTeam($message);
    }

    public function sendBookingConfirmed(array $data): bool
    {
        $message = "✅ ĐÃ XÁC NHẬN #{$data['booking_code']}\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: {$data['guest_name']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']}\n"
            . "💰 Tổng: " . number_format($data['total_pay']) . "đ\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👨‍💼 Xác nhận bởi: {$data['confirmed_by']}";

        return $this->sendToTeam($message);
    }

    public function sendBookingCancelled(array $data): bool
    {
        $message = "❌ ĐÃ HUỶ #{$data['booking_code']}\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👤 Khách: {$data['guest_name']}\n"
            . "🏠 Phòng: {$data['room_name']}\n"
            . "📅 {$data['check_in']} → {$data['check_out']}\n"
            . "━━━━━━━━━━━━━━━\n"
            . "👨‍💼 Huỷ bởi: {$data['cancelled_by']}";

        return $this->sendToTeam($message);
    }

    /**
     * Refresh access token khi hết hạn
     * Zalo OA access token hết hạn sau ~90 ngày
     */
    public function refreshAccessToken(): ?string
    {
        $refreshToken = config('services.zalo.oa_refresh_token', '');
        $appId = config('services.zalo.app_id', '');
        $appSecret = config('services.zalo.app_secret', '');

        if (empty($refreshToken) || empty($appId) || empty($appSecret)) {
            Log::error('Zalo refresh token config missing');
            return null;
        }

        try {
            $response = Http::asForm()->post('https://oauth.zaloapp.com/v4/oa/access_token', [
                'refresh_token' => $refreshToken,
                'app_id' => $appId,
                'grant_type' => 'refresh_token',
            ]);

            $data = $response->json();

            if (!empty($data['access_token'])) {
                return $data['access_token'];
            }

            Log::error('Zalo refresh token failed: ' . json_encode($data));
            return null;
        } catch (\Exception $e) {
            Log::error('Zalo refresh token error: ' . $e->getMessage());
            return null;
        }
    }
}
