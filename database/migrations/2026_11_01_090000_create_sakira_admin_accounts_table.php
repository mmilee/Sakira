<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sakira_admin_accounts')) return;
        Schema::create('sakira_admin_accounts', function (Blueprint $table): void {
            $table->foreignId('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $table->string('account', 64)->unique();
            // Nullable DATETIME kompatibel dengan konfigurasi MySQL/MariaDB lama.
            $table->dateTime('created_at')->nullable();
            $table->dateTime('updated_at')->nullable();
        });
    }

    public function down(): void { Schema::dropIfExists('sakira_admin_accounts'); }
};
