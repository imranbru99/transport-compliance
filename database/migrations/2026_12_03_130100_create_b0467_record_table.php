<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0467_record', function (Blueprint $table) {
            $table->id();
            $table->string('control_name');
            $table->string('rule_ref');
            $table->date('next_due')->nullable();
            $table->dateTime('departed_at')->nullable();
            $table->boolean('delivered')->default(false);
            $table->unsignedInteger('quantity_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0467_record');
    }
};
