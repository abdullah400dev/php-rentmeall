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
        Schema::create('lender_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('render_id')->constrained('rentals');
            $table->foreignId('lender_id')->constrained('users');
            $table->mediumText('review');
            $table->integer('review_score');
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
        Schema::dropIfExists('lender_reviews');
    }
};
