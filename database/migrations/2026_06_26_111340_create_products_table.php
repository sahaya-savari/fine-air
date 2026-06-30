// database/migrations/2026_06_26_111340_create_products_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            
            // Fan-specific fields
            $table->enum('fan_type', ['ceiling', 'table', 'wall', 'pedestal', 'exhaust', 'tower'])->default('ceiling');
            $table->string('brand')->nullable();
            $table->string('model_number')->nullable();
            $table->integer('blade_size')->nullable()->comment('Blade size in inches');
            $table->integer('rpm')->nullable()->comment('Rotations per minute');
            $table->integer('wattage')->nullable()->comment('Power consumption in watts');
            $table->integer('voltage')->nullable()->comment('Voltage rating');
            $table->integer('number_of_blades')->default(3);
            $table->string('color')->nullable();
            $table->string('material')->nullable();
            $table->boolean('has_remote')->default(false);
            $table->boolean('has_light')->default(false);
            $table->boolean('is_energy_star')->default(false);
            $table->integer('warranty_years')->default(1);
            $table->string('image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};