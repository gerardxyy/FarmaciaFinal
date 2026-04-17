<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('edad')->nullable()->after('email');
            $table->string('puesto')->nullable()->after('edad');
            $table->string('turno')->nullable()->after('puesto');
            $table->string('role')->default('mostrador')->after('turno');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['edad', 'puesto', 'turno', 'role']);
        });
    }
};