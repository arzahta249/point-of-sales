<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 255);
            });
        }

        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 255);
                $table->string('no_hp', 50)->nullable();
            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('categories')->restrictOnDelete()->cascadeOnUpdate();
                $table->string('sku', 100)->unique();
                $table->string('nama', 255);
                $table->string('foto', 255)->nullable();
                $table->decimal('harga_beli', 15, 2);
                $table->decimal('harga_jual', 15, 2);
                $table->integer('stok');
                $table->integer('stok_minimum');
            });
        }

        if (! Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete()->cascadeOnUpdate();
                $table->string('no_invoice', 100)->unique();
                $table->dateTime('tanggal');
                $table->decimal('subtotal', 15, 2);
                $table->decimal('diskon', 15, 2);
                $table->decimal('total', 15, 2);
                $table->string('status', 50);
            });
        }

        if (! Schema::hasTable('transaction_items')) {
            Schema::create('transaction_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('product_id')->constrained('products')->restrictOnDelete()->cascadeOnUpdate();
                $table->integer('qty');
                $table->decimal('harga_satuan', 15, 2);
                $table->decimal('subtotal', 15, 2);
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete()->cascadeOnUpdate();
                $table->string('metode', 50);
                $table->decimal('jumlah_bayar', 15, 2);
                $table->decimal('kembalian', 15, 2);
            });
        }

        if (! Schema::hasTable('stock_logs')) {
            Schema::create('stock_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->string('tipe', 50);
                $table->integer('qty');
                $table->dateTime('tanggal');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('categories');
    }
};
