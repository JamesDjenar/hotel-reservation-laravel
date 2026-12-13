<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { public function up(): void { Schema::create('bookings', function (Blueprint $table) { $table->id(); $table->string('booking_code',40)->unique(); $table->foreignId('user_id')->constrained()->restrictOnDelete(); $table->foreignId('room_id')->constrained()->restrictOnDelete(); $table->date('check_in'); $table->date('check_out'); $table->unsignedSmallInteger('guests'); $table->unsignedSmallInteger('nights'); $table->decimal('total_price',12,2); $table->string('status',30)->default('pending_payment')->index(); $table->text('notes')->nullable(); $table->timestamps(); $table->softDeletes(); $table->index(['room_id','check_in','check_out']); }); } public function down(): void { Schema::dropIfExists('bookings'); } };
