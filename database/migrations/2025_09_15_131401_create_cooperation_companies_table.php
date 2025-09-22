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
        Schema::create('cooperation_companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('field_of_collaboration');
            $table->string('type_collaboration');
            $table->text('description_collaboration')->nullable();
            $table->date('start_collaboration');
            $table->date('finish_collaboration')->nullable();
            $table->string('document_collaboration')->nullable();
            $table->enum('status', ['active', 'finished', 'cancelled'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cooperation_companies');
    }
};
