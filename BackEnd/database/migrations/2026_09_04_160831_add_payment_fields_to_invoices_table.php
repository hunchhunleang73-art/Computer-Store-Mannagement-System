<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->string('payment_method')
                ->nullable()
                ->after('status');

            $table->string('payment_currency', 3)
                ->nullable()
                ->after('payment_method');

            $table->decimal('payment_amount', 15, 2)
                ->nullable()
                ->after('payment_currency');

            $table->string('payment_reference')
                ->nullable()
                ->unique()
                ->after('payment_amount');

            $table->string('payment_transaction_id')
                ->nullable()
                ->after('payment_reference');

            $table->string('payment_md5')
                ->nullable()
                ->after('payment_transaction_id');

            $table->text('payment_qr')
                ->nullable()
                ->after('payment_md5');

            $table->timestamp('paid_at')
                ->nullable()
                ->after('payment_qr');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {

            $table->dropColumn([
                'payment_method',
                'payment_currency',
                'payment_amount',
                'payment_reference',
                'payment_transaction_id',
                'payment_md5',
                'payment_qr',
                'paid_at',
            ]);

        });
    }
};