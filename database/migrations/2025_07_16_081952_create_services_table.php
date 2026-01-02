<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->string('title'); // "Vente de Matériel Informatique"
    $table->string('slug')->unique(); // "vente-materiel"
    $table->text('description'); // Points séparés par \n
    $table->string('icon_class')->default('bi-pc-display'); // Classes Bootstrap Icons
    $table->string('color_class')->default('bg-blue-100'); // Classes Tailwind
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('services');
    }
};