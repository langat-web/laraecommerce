<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Only add what is missing
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->default('POD');
            }
            if (!Schema::hasColumn('orders', 'paid_amount')) {
                $table->decimal('paid_amount', 10, 2)->nullable();
            }
            // Remove mpesa_receipt here since it already exists
        });
    }


};