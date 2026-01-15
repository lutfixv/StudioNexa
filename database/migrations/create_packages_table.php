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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tier')->nullable();              // <= ini yang tadinya nggak ada
            $table->unsignedInteger('price_monthly');
            $table->text('short_description')->nullable();
            $table->text('features')->nullable();            // disimpan sebagai JSON string, nanti di-cast ke array
            $table->unsignedInteger('usage_projects')->default(0);
            $table->unsignedInteger('usage_assets_mb')->default(0);
            $table->boolean('is_recommended')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
