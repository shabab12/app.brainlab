<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuizInvitationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quiz_invitations', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->boolean('now')->default(0);
            $table->boolean('view_results')->default(0);
            $table->dateTime('send_date')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('email_subject')->nullable();
            $table->foreignId('counselor_id')->nullable()->references('id')->on('users');
            $table->boolean('consumed')->default(0);
            $table->string('email_content')->nullable();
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
        Schema::dropIfExists('quiz_invitations');
    }
}
