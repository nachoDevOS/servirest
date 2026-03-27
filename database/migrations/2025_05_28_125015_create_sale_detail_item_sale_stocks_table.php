<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('sale_detail_item_sale_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saleDetail_id')->nullable()->constrained('sale_details');
            $table->foreignId('itemStock_id')->nullable()->constrained('item_stocks');
            $table->decimal('quantity', 10, 2)->nullable();
            $table->timestamps();
            $table->foreignId('registerUser_id')->nullable()->constrained('users');
            $table->string('registerRole')->nullable();
            $table->softDeletes();
            $table->foreignId('deleteUser_id')->nullable()->constrained('users');
            $table->string('deleteRole')->nullable();
            $table->text('deleteObservation')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('sale_detail_item_sale_stocks'); }
};
