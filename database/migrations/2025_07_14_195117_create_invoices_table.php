<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');
            $table->date('Due_date')->nullable();
            $table->string('product');
        
            $table->bigInteger('section_id')->unsigned();
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            $table->decimal('Amount_collection')->nullable();
            $table->decimal('Amount_Commission')->nullable();
            $table->decimal(column: 'Discount');
            $table->string('Rate_Vat');
            $table->decimal('Value_Vat',8, 2);
            $table->decimal('Total', 8, 2);
            $table->string('Status')->default('unpaid');
            $table->integer('Value_status')->default(2);
            $table->text('note')->nullable();
            $table->date('Payment_date')->nullable();
            $table->string('user');
            $table->softDeletes();
                        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
