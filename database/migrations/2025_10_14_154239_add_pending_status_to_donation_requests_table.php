<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table with the new enum values
        if (DB::getDriverName() === 'sqlite') {
            // Create a temporary table with the new structure
            Schema::create('donation_requests_temp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->text('description');
                $table->string('category');
                $table->decimal('target_amount', 10, 2);
                $table->decimal('current_amount', 10, 2)->default(0);
                $table->enum('status', ['pending', 'active', 'completed', 'expired'])->default('pending');
                $table->timestamps();
            });

            // Copy data from old table to new table
            DB::statement('INSERT INTO donation_requests_temp SELECT * FROM donation_requests');

            // Drop old table and rename new table
            Schema::drop('donation_requests');
            Schema::rename('donation_requests_temp', 'donation_requests');
        } else {
            // For MySQL and other databases, use the original approach
            DB::statement("ALTER TABLE donation_requests MODIFY COLUMN status ENUM('pending', 'active', 'completed', 'expired') DEFAULT 'pending'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // Create a temporary table with the old structure
            Schema::create('donation_requests_temp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->text('description');
                $table->string('category');
                $table->decimal('target_amount', 10, 2);
                $table->decimal('current_amount', 10, 2)->default(0);
                $table->enum('status', ['active', 'completed', 'expired'])->default('active');
                $table->timestamps();
            });

            // Copy data from old table to new table
            DB::statement('INSERT INTO donation_requests_temp SELECT * FROM donation_requests');

            // Drop old table and rename new table
            Schema::drop('donation_requests');
            Schema::rename('donation_requests_temp', 'donation_requests');
        } else {
            // For MySQL and other databases, use the original approach
            DB::statement("ALTER TABLE donation_requests MODIFY COLUMN status ENUM('active', 'completed', 'expired') DEFAULT 'active'");
        }
    }
};
