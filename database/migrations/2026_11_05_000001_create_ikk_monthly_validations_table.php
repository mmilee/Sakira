<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ikk_monthly_validations', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('team_key', 40);
            $table->unsignedTinyInteger('month');
            $table->string('status', 20)->default('incomplete');
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->unique(['year', 'team_key', 'month'], 'ikk_validation_year_team_month_unique');
            $table->index(['year', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ikk_monthly_validations');
    }
};
