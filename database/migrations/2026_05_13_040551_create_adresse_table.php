<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adresse', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('entreprise_id')->unsigned();
            $table->string('rue', 255);
            $table->string('quartier', 100);
            $table->string('ville', 100);
            $table->string('code_postal', 20)->nullable();
            $table->string('complement', 255)->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adresse');
    }
};