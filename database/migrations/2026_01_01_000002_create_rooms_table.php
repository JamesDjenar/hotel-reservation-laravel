<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('rooms', function (Blueprint $table) { $table->id(); $table->foreignId('room_type_id')->constrained()->restrictOnDelete(); $table->string('room_number',20)->unique(); $table->unsignedSmallInteger('floor')->default(1); $table->decimal('price_per_night',12,2); $table->unsignedTinyInteger('capacity')->default(2); $table->text('description')->nullable(); $table->string('image_path')->nullable(); $table->string('status',20)->default('available')->index(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('rooms'); }
};
