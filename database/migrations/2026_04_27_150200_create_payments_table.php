<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('user_reference');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('SAR');
            $table->string('status')->default('pending');
            $table->string('provider')->default('hyperpay');
            $table->string('external_id')->nullable()->index();
            $table->string('payment_mode')->default('visa');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'user_reference']);
            $table->index(['project_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}

