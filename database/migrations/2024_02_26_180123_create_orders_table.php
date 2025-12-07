<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('customer_id')->nullable();
            $table->decimal('total_amount', $precision = 10, $scale = 2)->nullable();
            $table->decimal('discount', $precision = 10, $scale = 2)->nullable();
            $table->decimal('final_amount', $precision = 10, $scale = 2)->nullable();
            $table->tinyInteger('status')->default(0)->comment('0=Pending, 1=Complete, 2=Reject')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
