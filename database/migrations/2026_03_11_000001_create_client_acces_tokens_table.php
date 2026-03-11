<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_acces_tokens', function (Blueprint $table) {
            $table->id('id_token');
            $table->unsignedBigInteger('id_contact');
            $table->string('token', 255)->unique();
            $table->timestamp('date_creation')->useCurrent();
            $table->boolean('is_active')->default(true);

            $table->foreign('id_contact')
                  ->references('id_contact')
                  ->on('contacts')
                  ->onDelete('cascade');

            $table->index('token');
            $table->index('id_contact');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_acces_tokens');
    }
};
