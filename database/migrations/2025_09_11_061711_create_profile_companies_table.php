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
        Schema::create('profile_companies', function (Blueprint $table) {
            $table->id();
            $table->text('name_company');
            $table->string('logo_company')->nullable();
            $table->text('address_company');
            $table->string('phone_company');
            $table->text('vision_company')->nullable();
            $table->text('mission_company')->nullable();
            $table->string('email_company')->unique();
            $table->text('about_company')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_companies');
    }
};
