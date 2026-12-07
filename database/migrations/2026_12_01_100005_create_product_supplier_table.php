<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// many-to-many: бір тауарды бірнеше жеткізуші әкеледі, бір жеткізуші көп тауар әкеледі
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_supplier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->decimal('purchase_price', 10, 2); // сатып алу бағасы
            $table->unsignedSmallInteger('lead_days')->default(7); // жеткізу мерзімі (күн)
            $table->timestamps();
            $table->unique(['product_id', 'supplier_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_supplier');
    }
};
