<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->unique()->after('id');
            $table->string('prodi')->nullable()->after('nim');
            $table->string('angkatan', 4)->nullable()->after('prodi');
            $table->string('alamat')->nullable()->after('angkatan');
            $table->string('foto')->nullable()->after('alamat'); // path file
            // kolom bawaan users: name, email, password, dll sudah ada
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'prodi', 'angkatan', 'alamat', 'foto']);
        });
    }
};
