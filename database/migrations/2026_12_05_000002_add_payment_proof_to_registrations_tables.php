<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['test_registrations', 'dictee_registrations', 'formation_registrations'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('payment_proof')->nullable()->after('payment_reference');
            });
        }
    }

    public function down(): void
    {
        foreach (['test_registrations', 'dictee_registrations', 'formation_registrations'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('payment_proof');
            });
        }
    }
};
