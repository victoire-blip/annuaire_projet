<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engagement', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('entreprise_id')->unsigned();
            $table->integer('client_id')->unsigned()->nullable();
            $table->string('session_id', 100)->nullable();
            $table->enum('type_action', ['clic_appel', 'clic_itineraire', 'clic_partage', 'clic_favori', 'vue_detail', 'signalement']);
            $table->integer('score')->default(1);
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('client')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engagement');
    }
};