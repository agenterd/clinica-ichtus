<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('commerce_order', 64)->unique();
            $table->string('flow_plan_id', 80);
            $table->string('plan_label', 255);
            $table->unsignedInteger('amount_clp');
            $table->string('currency', 8)->default('CLP');
            $table->string('full_name', 180);
            $table->string('email', 180);
            $table->string('phone', 32);
            $table->string('region', 120);
            $table->string('commune', 120);
            $table->string('street', 180);
            $table->string('street_number', 32);
            $table->text('note')->nullable();
            $table->string('payment_status', 32)->default('pending');
            $table->string('flow_token', 120)->nullable();
            $table->string('flow_status', 64)->nullable();
            $table->json('flow_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
