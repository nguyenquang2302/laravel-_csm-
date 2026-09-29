<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rechargekeytb', function (Blueprint $table) {
            $table->date('SoldDate')->nullable()->after('PaidAt');
            $table->time('SoldTime')->nullable()->after('SoldDate');
        });
    }
    public function down(): void
    {
        Schema::table('rechargekeytb', function (Blueprint $table) {
            $table->dropColumn(['SoldDate', 'SoldTime',]);
        });
    }
};
