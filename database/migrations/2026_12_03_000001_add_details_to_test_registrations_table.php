<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_registrations', function (Blueprint $table) {
            $table->string('prenoms')->nullable()->after('name');
            $table->string('departement')->nullable()->after('prenoms');
            $table->string('commune')->nullable()->after('departement');
        });
    }

    public function down(): void
    {
        Schema::table('test_registrations', function (Blueprint $table) {
            $table->dropColumn(['prenoms', 'departement', 'commune']);
        });
    }
};
