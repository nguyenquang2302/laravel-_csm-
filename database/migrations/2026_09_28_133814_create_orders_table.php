<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // User Laravel thực hiện đơn hàng
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Key được giữ cho đơn hàng
            $table->unsignedInteger('recharge_key_id');

            // Mệnh giá tại thời điểm tạo đơn
            $table->decimal('amount', 9, 0);

            // pending | paid | expired | cancelled
            $table->string('status', 20)
                ->default('pending')
                ->index();

            // Mã/tham chiếu giao dịch ngân hàng
            $table->string('payment_reference', 100)
                ->nullable()
                ->index();

            // Thời điểm bắt đầu giữ key
            $table->timestamp('pending_since')
                ->nullable();

            // Thời điểm thanh toán thành công
            $table->timestamp('paid_at')
                ->nullable();

            $table->timestamps();

            $table->foreign('recharge_key_id')
                ->references('CardId')
                ->on('rechargekeytb')
                ->restrictOnDelete();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'pending_since']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
