<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_registrations', function (Blueprint $table) {
            $table->string('registration_type')->default('participant')->after('status');
            $table->unsignedSmallInteger('test_year')->nullable()->after('registration_type');
            $table->string('achievement')->nullable()->after('test_year');
            $table->string('current_activity')->nullable()->after('achievement');
        });
    }

    public function down(): void
    {
        Schema::table('test_registrations', function (Blueprint $table) {
            $table->dropColumn(['registration_type', 'test_year', 'achievement', 'current_activity']);
        });
    }
};
