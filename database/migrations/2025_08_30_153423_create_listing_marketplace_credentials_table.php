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
        Schema::create('listing_marketplace_credentials', function (Blueprint $table) {
            $table->id();
            $table->integer('marketplace_id');
            $table->string('accountid');
            $table->text('lmc_key');
            $table->text('lmc_secret')->nullable();
            $table->integer('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_marketplace_credentials');
    }
};
