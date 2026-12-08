<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('verses', function (Blueprint $table): void {
            $table->id();
            // The book's position in the Bible, from 1 (Genesis) to 66 (Revelation).
            $table->unsignedSmallInteger('book');
            $table->unsignedSmallInteger('chapter');
            $table->unsignedSmallInteger('verse');
            // Null until the text is fetched from the ESV API, for example
            // when the verse was saved with no API key set.
            $table->text('text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verses');
    }
};
