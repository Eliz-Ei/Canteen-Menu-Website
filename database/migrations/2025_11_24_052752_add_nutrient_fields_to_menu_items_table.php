<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Remove the old calories column
            $table->dropColumn('calories');
            
            // Add new nutrient columns
            $table->string('calories_range')->nullable();
            $table->string('total_fat')->nullable();
            $table->string('saturated_fat')->nullable();
            $table->string('total_carbohydrates')->nullable();
            $table->string('sugars')->nullable();
            $table->string('protein')->nullable();
        });
    }

    public function down()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Add back the old calories column
            $table->integer('calories')->nullable();
            
            // Remove the new nutrient columns
            $table->dropColumn([
                'calories_range',
                'total_fat', 
                'saturated_fat',
                'total_carbohydrates',
                'sugars',
                'protein'
            ]);
        });
    }
};