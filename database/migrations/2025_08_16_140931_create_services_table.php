<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateServicesTable extends Migration{
    public function up(): void{
        Schema::create('services' , function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('duration')->nullable(); // e.g., 00:30:00
            $table->decimal('price', 8, 2);
            $table->timestamps();
    });
}

    public function down(): void{
        Schema::dropIfExists('services');
}
}