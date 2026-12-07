<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Admin paneldən dəyişdirilən ayarlar (məs. trafik qiymətləri)
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // Trafik sifarişi: müştərinin izləmə linki və çatdırılmış ziyarət sayı
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_token', 64)->nullable()->unique()->after('status');
            $table->unsignedInteger('delivered')->nullable()->after('tracking_token');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['tracking_token']);
            $table->dropColumn(['tracking_token', 'delivered']);
        });

        Schema::dropIfExists('settings');
    }
};
