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
        Schema::create('station_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('station_id')
                ->constrained('stations')
                ->onDelete('cascade');

            // user who created the request
            $table->foreignId('requester_id')
                ->constrained('users')
                ->onDelete('cascade');

            // user who processed the request (nullable)
            $table->foreignId('resolver_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            $table->integer('quantity');

            // 0 - pending (default), 1 - processed
            $table->tinyInteger('status')->default(0);

            // total amount for this request
            $table->decimal('request_amount', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('station_requests');
    }
};
