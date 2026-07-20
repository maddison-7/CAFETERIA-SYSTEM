<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('mobile_money_provider')->nullable()->after('payment_method');
            $table->string('mobile_money_number')->nullable()->after('mobile_money_provider');
            $table->string('transaction_id')->nullable()->after('mobile_money_number');
            $table->string('status')->default('pending')->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['mobile_money_provider', 'mobile_money_number', 'transaction_id', 'status']);
        });
    }
};