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
        Schema::create('fingerprint_requests', function (Blueprint $table) {
            $table->id();
            $table->string('fp_request_id')->unique()->index();
            $table->string('visitor_id')->nullable()->index();
            $table->string('ip_address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->text('raw_data')->nullable(); // Store full JSON response
            $table->timestamp('request_timestamp')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fingerprint_requests');
    }
};
