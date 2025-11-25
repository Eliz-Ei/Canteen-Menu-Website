<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Check if calories column exists before trying to remove it
            if (Schema::hasColumn('menu_items', 'calories')) {
                $table->dropColumn('calories');
            }
            
            // Add new nutrient columns if they don't exist
            if (!Schema::hasColumn('menu_items', 'calories_range')) {
                $table->string('calories_range')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'total_fat')) {
                $table->string('total_fat')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'saturated_fat')) {
                $table->string('saturated_fat')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'total_carbohydrates')) {
                $table->string('total_carbohydrates')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'sugars')) {
                $table->string('sugars')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'protein')) {
                $table->string('protein')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            // Add back calories column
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