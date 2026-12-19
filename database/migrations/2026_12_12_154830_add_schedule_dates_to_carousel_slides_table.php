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
        Schema::table('carousel_slides', function (Blueprint $table): void {
            $table->boolean('is_unlimited')->default(true)->after('sort_order');
            $table->date('starts_at')->nullable()->after('is_unlimited');
            $table->date('ends_at')->nullable()->after('starts_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carousel_slides', function (Blueprint $table): void {
            $table->dropColumn(['is_unlimited', 'starts_at', 'ends_at']);
        });
    }
};
