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
        Schema::create('contribution_plans', function (Blueprint $table) {
            $table->id();
             $table->string('plan_name');
    $table->integer('monthly_amount');
    $table->integer('duration_months')->nullable(); 
    $table->unsignedTinyInteger('due_day')->default(1); 
    $table->integer('grace_period')->default(1);
    $table->integer('penalty_per_day')->default(100);
    $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contribution_plans');
    }
};
