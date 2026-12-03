<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0952_party', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('phone_no');
            $table->string('city_name');
            $table->date('due_on')->nullable();
            $table->string('priority_band');
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0952_party');
    }
};
