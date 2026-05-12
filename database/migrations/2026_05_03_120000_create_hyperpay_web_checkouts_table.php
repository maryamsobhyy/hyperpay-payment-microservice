<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHyperpayWebCheckoutsTable extends Migration
{
    public function up()
    {
        Schema::create('hyperpay_web_checkouts', function (Blueprint $table) {
            $table->id();
            $table->string('checkout_id', 128)->index();
            $table->string('merchant_transaction_id', 128)->index();
            $table->string('entity_id', 64);
            $table->string('channel', 16);
            $table->unsignedInteger('amount_sar_integer');
            $table->char('currency', 3)->default('SAR');
            $table->string('result_code', 64)->nullable();
            $table->string('mapped_outcome', 16)->nullable();
            $table->json('create_response')->nullable();
            $table->json('status_response')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hyperpay_web_checkouts');
    }
}
