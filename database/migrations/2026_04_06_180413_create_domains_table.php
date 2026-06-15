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
    Schema::create('domains', function (Blueprint $table) {
        $table->id();
        $table->string('customer_id');
        $table->string('domain_name');
        $table->date('buy_date');
        $table->string('year_of_buy');
        $table->date('renew_date');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
