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
        Schema::create('marketplace_listing_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('marketplace');
            $table->string('sku');
            $table->string('status');
            $table->string('submissionId');            
            $table->json('issues'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketplace_listing_statuses');
    }
};
