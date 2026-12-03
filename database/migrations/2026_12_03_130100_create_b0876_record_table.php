<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0876_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->dateTime('booked_for')->nullable();
            $table->decimal('charge_amt', 12, 2)->default(0);
            $table->text('desk_note')->nullable();
            $table->string('priority_band');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0876_record');
    }
};
