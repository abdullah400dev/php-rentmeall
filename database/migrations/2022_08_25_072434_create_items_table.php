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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->BigInteger('category');
            $table->text('description');
            $table->json('pics');
            $table->string('postcode');
            $table->string('address');
            $table->string('item_value');
            $table->bigInteger('rental_days');
            $table->bigInteger('day_price');
            $table->bigInteger('week_price');
            $table->bigInteger('month_price');
            $table->integer('status');
            $table->softDeletes('deleted_at', 0);	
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
        Schema::dropIfExists('items');
    }
};
