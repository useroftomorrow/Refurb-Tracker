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
     
        Schema::create('status', function (Blueprint $table) {
            $table->id();
            $table->integer('key');
            $table->string('value');
            $table->boolean('active');
            $table->timestamps();
        });

        Schema::create('laptops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('status_id')->nullable()->constrained('status')->cascadeOnDelete();
            $table->string('grades');
            $table->string('serienummer')->unique();
            $table->string('merk');
            $table->string('model');
            $table->string('ram');
            $table->string('opslag');
            $table->string('processor');
            $table->timestamps();
        });
        
        Schema::create('leners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamps();
        });

        Schema::create('uitleningen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laptops_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('leners_id')->nullable()->constrained()->cascadeOnDelete();
            $table->datetime('startdatum')->nullable();
            $table->datetime('vrw_retourdatum')->nullable();
            $table->datetime('wrkl_retourdatum')->nullable();
            $table->string('opmerking');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uitleningen');
        Schema::dropIfExists('laptops');
        Schema::dropIfExists('leners');
        Schema::dropIfExists('status');
    }
};
