<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('number');
            $table->integer('capacity')->nullable();
            $table->boolean('active')->default(true);
            $table->string('token')->unique();
            $table->timestamps();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('restaurant_table_id')->nullable()->constrained('restaurant_tables');
        });
    }
    public function down(): void {
        Schema::table('sales', fn($t) => $t->dropColumn('restaurant_table_id'));
        Schema::dropIfExists('restaurant_tables');
    }
};
