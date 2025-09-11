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
        Schema::create('plan_stages', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('contribution_plan_id'); // FK to contribution_plans
            $table->string('stage_name'); 
            $table->integer('stage_order')->default(1); // 1 = first stage, 2 = second, etc.
            $table->integer('monthly_amount'); // contribution amount
            $table->integer('duration_months')->nullable(); // null = indefinite (thereafter)
            $table->tinyInteger('due_day')->unsigned()->default(1); // due day of the month
            $table->integer('grace_period')->default(1); // grace days
            $table->integer('penalty_per_day')->default(100); // penalty
            $table->enum('status', ['active', 'inactive'])->default('active'); // stage status
            $table->softDeletes();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_stages');
    }
};
