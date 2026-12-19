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
        Schema::table('surveys', function (Blueprint $table): void {
            $table->string('survey_code', 32)->nullable()->unique()->after('slug');
            $table->boolean('is_unlimited')->default(true)->after('is_published');
            $table->date('starts_at')->nullable()->after('is_unlimited');
            $table->date('ends_at')->nullable()->after('starts_at');
        });

        Schema::table('survey_responses', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('survey_code', 32)->nullable()->index()->after('survey_id');
            $table->string('respondent_name', 120)->nullable()->after('user_id');
            $table->string('respondent_email', 150)->nullable()->after('respondent_name');
            $table->string('ip_address', 45)->nullable()->after('respondent_email');
            $table->unsignedSmallInteger('response_year')->nullable()->index()->after('status');
            $table->unsignedTinyInteger('response_month')->nullable()->index()->after('response_year');
            $table->unsignedTinyInteger('response_day')->nullable()->index()->after('response_month');
            $table->timestamp('responded_at')->nullable()->after('response_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table): void {
            $table->dropColumn([
                'survey_code',
                'respondent_name',
                'respondent_email',
                'ip_address',
                'response_year',
                'response_month',
                'response_day',
                'responded_at',
            ]);
        });

        Schema::table('surveys', function (Blueprint $table): void {
            $table->dropUnique(['survey_code']);
            $table->dropColumn(['survey_code', 'is_unlimited', 'starts_at', 'ends_at']);
        });
    }
};
