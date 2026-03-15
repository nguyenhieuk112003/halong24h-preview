<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class TelegramTest extends Command
{
    protected $signature = 'telegram:test';
    protected $description = 'Gửi tin nhắn test để kiểm tra kết nối Telegram Bot';

    public function handle(TelegramService $telegram): int
    {
        if (!$telegram->isConfigured()) {
            $this->error('❌ Chưa cấu hình Telegram Bot!');
            $this->info('Hãy thêm TELEGRAM_BOT_TOKEN và TELEGRAM_CHAT_ID vào file .env');
            return Command::FAILURE;
        }

        $this->info('Đang gửi tin nhắn test...');

        $result = $telegram->sendMessage(
            "🔔 <b>HaLong24h - Test thông báo</b>\n\n"
            . "✅ Kết nối Telegram Bot thành công!\n"
            . "📅 Thời gian: " . now()->format('d/m/Y H:i:s') . "\n\n"
            . "Hệ thống sẽ gửi thông báo qua đây khi có:\n"
            . "• 🏨 Đơn đặt phòng mới\n"
            . "• ✅ Đơn được xác nhận\n"
            . "• ❌ Đơn bị huỷ"
        );

        if ($result) {
            $this->info('✅ Gửi thành công! Kiểm tra group Telegram.');
            return Command::SUCCESS;
        }

        $this->error('❌ Gửi thất bại. Kiểm tra BOT_TOKEN và CHAT_ID.');
        return Command::FAILURE;
    }
}
