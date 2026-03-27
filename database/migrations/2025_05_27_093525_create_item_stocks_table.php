<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('item_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->nullable()->constrained('items');
            $table->string('lote')->nullable();
            $table->date('expirationDate')->nullable();
            $table->decimal('quantity', 10, 2)->nullable();
            $table->decimal('stock', 10, 2)->nullable();
            $table->decimal('pricePurchase', 10, 2)->nullable();
            $table->string('type')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();
            $table->foreignId('registerUser_id')->nullable()->constrained('users');
            $table->string('registerRole')->nullable();
            $table->softDeletes();
            $table->foreignId('deleteUser_id')->nullable()->constrained('users');
            $table->string('deleteRole')->nullable();
            $table->text('deleteObservation')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('item_stocks'); }
};
