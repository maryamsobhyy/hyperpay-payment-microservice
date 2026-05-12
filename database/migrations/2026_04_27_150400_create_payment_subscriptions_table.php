<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('payment_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->string('user_reference');
            $table->string('plan_id');
            $table->string('status')->default('active');
            $table->timestamp('renewal_date')->nullable();
            $table->string('provider_subscription_id')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'user_reference']);
            $table->index(['project_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_subscriptions');
    }
}

