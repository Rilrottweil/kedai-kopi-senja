<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('api_token', 80)->unique()->nullable()->default(null)->after('must_change_password');
        });

        // Perbarui nama staf kasir menjadi kasir01
        \Illuminate\Support\Facades\DB::table('users')
            ->where('username', 'kasir01')
            ->orWhere('role', 'kasir')
            ->update(['name' => 'kasir01']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('api_token');
        });
    }
};
