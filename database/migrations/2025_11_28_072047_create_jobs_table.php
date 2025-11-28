<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();

            // Long titles from scraper, use TEXT instead of VARCHAR
            $table->text('title');

            $table->string('company')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_remote')->nullable();
            $table->string('employment_type')->nullable(); // Permanent/Temporary/Contract etc.
            $table->date('date_posted')->nullable();

            $table->text('description')->nullable();
            $table->text('duties')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('how_to_apply')->nullable();

            $table->string('url')->nullable();
            $table->string('source')->nullable();
            $table->timestamp('date_scraped')->nullable();

            // optional categories (IT, Finance, Admin, etc.)
            $table->string('category')->nullable();

            $table->timestamps();

            // Optional: if you want a DB-level unique constraint, you can use a composite index.
            // Because MySQL cannot index full TEXT easily, you may want to keep it at app level.
            // Example (if title was still string): $table->unique(['title', 'company', 'source', 'url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
