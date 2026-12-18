<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ikk_monthly_validations', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('status');
            $table->string('original_filename')->nullable()->after('file_path');
            $table->unsignedBigInteger('file_size')->nullable()->after('original_filename');
        });
    }

    public function down(): void
    {
        Schema::table('ikk_monthly_validations', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'original_filename', 'file_size']);
        });
    }
};
