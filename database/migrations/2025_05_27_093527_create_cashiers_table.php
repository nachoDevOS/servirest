<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cashiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('sale')->nullable();
            $table->string('title')->nullable();
            $table->decimal('amountOpening', 10, 2)->nullable();
            $table->decimal('amountExpectedClosing', 10, 2)->nullable();
            $table->decimal('amountClosed', 10, 2)->nullable();
            $table->decimal('amountMissing', 10, 2)->nullable();
            $table->decimal('amountLeftover', 10, 2)->nullable();
            $table->text('observation')->nullable();
            $table->string('status')->nullable();
            $table->dateTime('view')->nullable();
            $table->dateTime('closed_at')->nullable();
            $table->foreignId('closeUser_id')->nullable()->constrained('users');
            $table->timestamps();
            $table->foreignId('registerUser_id')->nullable()->constrained('users');
            $table->string('registerRole')->nullable();
            $table->softDeletes();
            $table->foreignId('deleteUser_id')->nullable()->constrained('users');
            $table->string('deleteRole')->nullable();
            $table->text('deleteObservation')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('cashiers'); }
};
