
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rechargekeytb', function (Blueprint $table) {
            $table->unsignedInteger('CardId');
            $table->string('CardKey', 30)->unique();
            $table->decimal('CardValue', 9, 0);

            $table->date('ExpiryDate');
            $table->date('CreateDate');
            $table->time('CreateTime');

            // 0 = Chưa mua
            // 1 = Đang chờ thanh toán
            // 2 = Đã thanh toán
            $table->unsignedTinyInteger('Status')->default(0);

            // User đang thanh toán
            $table->unsignedInteger('SoldUserId')->nullable();

            // Thời điểm bắt đầu chờ thanh toán
            $table->timestamp('PendingSince')->nullable();

            // Thời điểm thanh toán thành công
            $table->timestamp('PaidAt')->nullable();

            $table->index('SoldUserId');
            $table->index([
                'CardValue',
                'Status',
                'CardId',
            ]);

            $table->primary('CardId');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rechargekeytb');
    }
};
