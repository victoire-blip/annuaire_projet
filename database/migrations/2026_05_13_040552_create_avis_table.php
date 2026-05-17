<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('note');
            $table->text('commentaire')->nullable();
            $table->integer('client_id')->unsigned();
            $table->integer('entreprise_id')->unsigned();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();

            $table->foreign('client_id')->references('id')->on('client')->onDelete('cascade');
            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};