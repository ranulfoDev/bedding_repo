<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');

           $table->string('image')->nullable();
$table->integer('bid_count')->default(0);
$table->boolean('is_featured')->default(false);

            $table->decimal('starting_price', 12, 2);
            $table->decimal('current_price', 12, 2);

            // FIX
            $table->dateTime('start_time');
            $table->dateTime('end_time');

        $table->enum('status', [
    'pending',
    'approved',
    'rejected',
    'active',
    'ended',
    'cancelled'
])->default('pending');

            $table->foreignId('winner_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};