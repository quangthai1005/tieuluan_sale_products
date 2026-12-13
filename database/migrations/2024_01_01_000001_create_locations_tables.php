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
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index();
            $table->string('type')->nullable();
            $table->string('name');
            $table->string('full_name')->nullable();
            $table->text('description')->nullable();
            $table->string('region_code')->nullable();
            $table->string('region_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('province_id');
            $table->string('code')->nullable()->index();
            $table->string('type')->nullable();
            $table->string('name');
            $table->string('full_name')->nullable();
            $table->text('description')->nullable();
            $table->string('city_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('province_id')->references('id')->on('provinces')->cascadeOnDelete();
        });

        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('district_id');
            $table->string('code')->nullable()->index();
            $table->string('type')->nullable();
            $table->string('name');
            $table->string('full_name')->nullable();
            $table->text('description')->nullable();
            $table->string('city_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('district_id')->references('id')->on('districts')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wards');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('provinces');
    }
};
