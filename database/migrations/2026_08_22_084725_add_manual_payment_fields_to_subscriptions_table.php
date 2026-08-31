<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {




            $table->timestamp('paid_at')
                ->nullable()
                ->after('payment_reference');

            $table->text('admin_note')
                ->nullable()
                ->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_reference',
                'paid_at',
                'admin_note',
            ]);
        });
    }
};
