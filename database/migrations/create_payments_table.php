<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->increments('id');

            $table->decimal('value');
            $table->boolean('async')->default(0);

            $table->string('status');

            $table->dateTime('paid_at')->nullable();

            $table->string('gateway');
            $table->string('pgm_payment_id')->nullable();
            $table->string('comments_operator')->nullable();
            $table->text('boleto_url')->nullable();
            $table->date('boleto_expiration_date')->nullable();
            $table->text('boleto_barcode')->nullable();
            $table->text('boleto_instructions')->nullable();

            $table->integer('credit_card_id')->unsigned()->index()->nullable();
            $table->foreign('credit_card_id')->references('id')->on('credit_cards');

            $table->morphs('payable');

            $table->nullableMorphs('relateable');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
