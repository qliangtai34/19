<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBreaksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('breaks', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('attendance_id'); // どの勤怠の休憩か
        $table->dateTime('break_start')->nullable();
        $table->dateTime('break_end')->nullable();
        $table->timestamps();

        // 参照制約
        $table->foreign('attendance_id')
              ->references('id')
              ->on('attendances')
              ->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('breaks');
    }
}