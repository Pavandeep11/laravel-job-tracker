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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
    
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
    
            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->cascadeOnDelete();
    
            $table->string('status')->default('wishlist');
    
            $table->date('applied_at')->nullable();
    
            $table->text('cover_letter')->nullable();
    
            $table->string('resume_version')->nullable();
    
            $table->timestamps();
    
            $table->index(['user_id', 'status']);
            $table->index(['job_posting_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
