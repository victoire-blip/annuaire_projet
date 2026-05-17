<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itineraire_sauvegarde', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('client_id')->unsigned();
            $table->integer('entreprise_id')->unsigned();
            $table->decimal('point_depart_lat', 10, 8);
            $table->decimal('point_depart_lng', 11, 8);
            $table->enum('mode_transport', ['voiture', 'pied', 'velo', 'transport'])->default('voiture');
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('client_id')->references('id')->on('client')->onDelete('cascade');
            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itineraire_sauvegarde');
    }
};