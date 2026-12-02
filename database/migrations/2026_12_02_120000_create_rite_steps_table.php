<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rite_steps', function (Blueprint $table) {
            $table->id();
            $table->string('rite_name');
            $table->string('journey');
            $table->string('rite_day');
            $table->date('done_on')->nullable();
            $table->boolean('completed')->default(false);
            $table->string('group_name');
            $table->text('coach_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rite_steps');
    }
};
