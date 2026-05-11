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
        Schema::create('todo_apis', function (Blueprint $table) {
           $table->id();
   $table->string('nombre');
   $table->text('descripcion');
   $table->string('categoria');
   $table->integer('cantidad');
   $table->decimal('precio', 10, 2);
   $table->date('fecha');
   $table->boolean('estado')->default(true);
   $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todo_apis');
    }
};
