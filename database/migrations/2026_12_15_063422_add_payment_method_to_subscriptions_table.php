<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Databases set up before this migration already have the column,
     * added outside of migrations, so it is only created when missing.
     */
    public function up(): void
    {
        if (Schema::hasColumn('subscriptions', 'payment_method')) {
            return;
        }

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('payment_method', 30)->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
