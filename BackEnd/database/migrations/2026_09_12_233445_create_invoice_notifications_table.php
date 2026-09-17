<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoice_notifications', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Invoice
            |--------------------------------------------------------------------------
            */

            $table->foreignId('invoice_id')
                ->constrained('invoices')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Admin notification read state
            |--------------------------------------------------------------------------
            */

            $table->boolean('read')->default(false);

            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Prevent duplicate notification for same invoice
            |--------------------------------------------------------------------------
            */

            $table->unique('invoice_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_notifications');
    }
};