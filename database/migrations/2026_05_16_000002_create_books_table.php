<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('books', function (Blueprint $table) {
      $table->id();
      $table->foreignId('category_id')->constrained()->onDelete('cascade');
      $table->string('title');
      $table->string('author')->nullable();
      $table->text('description')->nullable();
      $table->decimal('price', 10, 2)->default(0);
      $table->integer('stock')->default(0);
      $table->string('cover')->nullable();
      $table->timestamps();
    });
  }

  public function down()
  {
    Schema::dropIfExists('books');
  }
};
