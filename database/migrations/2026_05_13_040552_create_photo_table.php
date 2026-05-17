<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photo', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('entreprise_id')->unsigned();
            $table->string('url');
            $table->string('description', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();

            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo');
    }
};