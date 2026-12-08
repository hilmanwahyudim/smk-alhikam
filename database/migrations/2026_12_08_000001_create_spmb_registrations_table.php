<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spmb_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_code')->unique();
            $table->string('full_name');
            $table->string('nisn')->nullable();
            $table->string('origin_school');
            $table->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $table->string('wave');
            $table->string('phone');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->text('address');
            $table->text('notes')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmb_registrations');
    }
};
