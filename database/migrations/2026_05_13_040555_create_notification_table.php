<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->integer('client_id')->unsigned()->nullable();
            $table->integer('administrateur_id')->unsigned()->nullable();
            $table->enum('type', ['info', 'success', 'warning', 'danger'])->default('info');
            $table->string('titre');
            $table->text('message');
            $table->boolean('lue')->default(0);
            $table->string('lien')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();

            $table->foreign('client_id')->references('id')->on('client')->onDelete('cascade');
            $table->foreign('administrateur_id')->references('id')->on('administrateur')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification');
    }
};