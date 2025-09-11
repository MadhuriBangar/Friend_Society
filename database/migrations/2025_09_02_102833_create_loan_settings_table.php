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
        Schema::create('loan_settings', function (Blueprint $table) {
            $table->id();
             $table->decimal('max_loan_amount', 10, 2);
        $table->tinyInteger('max_active_loans')->unsigned();
        $table->tinyInteger('reapplication_gap_days')->unsigned();
        $table->tinyInteger('repayment_duration_months')->unsigned();
        $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_settings');
    }
};
