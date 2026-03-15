<?php

namespace App\Console\Commands;

use App\Services\ZaloService;
use Illuminate\Console\Command;

class ZaloTest extends Command
{
    protected $signature = 'zalo:test';
    protected $description = 'Gửi tin nhắn test để kiểm tra kết nối Zalo OA';

    public function handle(ZaloService $zalo): int
    {
        if (!$zalo->isConfigured()) {
            $this->error('❌ Chưa cấu hình Zalo OA!');
            $this->newLine();
            $this->info('Cần thêm vào .env:');
            $this->line('  ZALO_OA_ACCESS_TOKEN=...');
            $this->line('  ZALO_TEAM_USER_IDS=user_id_1,user_id_2,user_id_3');
            $this->newLine();
            $this->info('Xem hướng dẫn lấy token và user_id bên dưới.');
            return Command::FAILURE;
        }

        $this->info('Đang gửi tin nhắn test đến team...');

        $result = $zalo->sendToTeam(
            "🔔 HaLong24h - Test thông báo\n\n"
            . "✅ Kết nối Zalo OA thành công!\n"
            . "📅 Thời gian: " . now()->format('d/m/Y H:i:s') . "\n\n"
            . "Hệ thống sẽ gửi thông báo qua đây khi có:\n"
            . "• 🏨 Đơn đặt phòng mới\n"
            . "• ✅ Đơn được xác nhận\n"
            . "• ❌ Đơn bị huỷ"
        );

        $this->info("✅ Thành công: {$result['success']} | ❌ Thất bại: {$result['failed']}");

        if ($result['failed'] > 0) {
            $this->warn('Lưu ý: Zalo OA chỉ gửi được cho user đã nhắn tin với OA trong 7 ngày gần nhất.');
            $this->warn('Nếu thất bại, hãy nhắn tin cho OA trước rồi test lại.');
        }

        return $result['success'] > 0 ? Command::SUCCESS : Command::FAILURE;
    }
}
