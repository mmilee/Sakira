<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $broker = config('auth.defaults.passwords', 'users');
        $schema = Schema::connection(config('auth.passwords.'.$broker.'.connection'));
        $table = config('auth.passwords.'.$broker.'.table', 'password_reset_tokens');
        if (! $schema->hasTable($table)) $schema->create($table, function (Blueprint $t): void {
            $t->string('email')->primary();
            $t->string('token');
            $t->dateTime('created_at')->nullable();
        });
    }

    public function down(): void
    {
        // Tabel ini dapat dipakai migrasi Laravel sebelumnya; jangan hapus datanya.
    }
};
