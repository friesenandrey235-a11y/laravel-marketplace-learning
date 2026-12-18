<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Link a demo order to its single seller while keeping older rows intact.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('seller_id')
                ->nullable()
                ->after('user_id')
                ->constrained('users')
                ->restrictOnDelete();
        });
    }

    /**
     * Remove the seller relationship when rolling back this lesson.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seller_id');
        });
    }
};
