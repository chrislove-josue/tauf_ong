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
                $table->string('payment_method')->nullable()->after('status');
                $table->string('payment_reference')->nullable()->after('payment_method');
                $table->string('payment_status')->default('en_attente')->after('payment_reference');
                $table->unsignedInteger('amount')->nullable()->after('payment_status');
                $table->timestamp('paid_at')->nullable()->after('amount');
            });
        }
    }

    public function down(): void
    {
        foreach (['test_registrations', 'dictee_registrations', 'formation_registrations'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['payment_method', 'payment_reference', 'payment_status', 'amount', 'paid_at']);
            });
        }
    }
};
