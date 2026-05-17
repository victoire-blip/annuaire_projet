<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historique_modification', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('entreprise_id')->unsigned();
            $table->integer('administrateur_id')->unsigned();
            $table->string('champ_modifie', 100);
            $table->text('ancienne_valeur')->nullable();
            $table->text('nouvelle_valeur')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
            $table->foreign('administrateur_id')->references('id')->on('administrateur')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_modification');
    }
};