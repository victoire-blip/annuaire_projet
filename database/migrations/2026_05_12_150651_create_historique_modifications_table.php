<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('historique_modifications', function (Blueprint $table) {
            $table->id();
            $table->string('table_concernee');
            $table->unsignedInteger('enregistrement_id');
            $table->string('champ_modifie');
            $table->text('ancienne_valeur')->nullable();
            $table->text('nouvelle_valeur')->nullable();
            $table->unsignedInteger('modifie_par')->nullable();
            $table->enum('role_modificateur', ['client', 'entreprise', 'admin'])->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('historique_modifications');
    }
};