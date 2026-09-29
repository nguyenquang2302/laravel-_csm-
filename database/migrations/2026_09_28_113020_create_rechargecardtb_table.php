<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rechargecardtb', function (Blueprint $table) {
            $table->increments('CardId');

            $table->string('CardCode', 30);
            $table->decimal('CardValue', 9, 0);

            $table->date('ExpiryDate');
            $table->date('CreateDate');
            $table->time('CreateTime');

            $table->date('ModifyDate')->nullable();
            $table->time('ModifyTime')->nullable();

            $table->unsignedTinyInteger('Status')->nullable();
            $table->unsignedInteger('UserId')->nullable();

            $table->string('Note', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rechargecardtb');
    }
};

