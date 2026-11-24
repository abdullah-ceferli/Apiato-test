<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', static function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 120);
            $table->string('profession', 120);
            $table->string('short_bio', 500);
            $table->text('about')->nullable();
            $table->string('email', 254);
            $table->string('phone', 50)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('avatar')->nullable();
            $table->string('github_url', 2048)->nullable();
            $table->string('linkedin_url', 2048)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
