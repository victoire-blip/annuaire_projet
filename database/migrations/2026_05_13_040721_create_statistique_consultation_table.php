<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistique_consultation', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('entreprise_id')->unsigned();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->date('consulte_le');
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('entreprise_id')->references('id')->on('entreprise')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistique_consultation');
    }
};