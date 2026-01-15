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
        Schema::create('group_invitations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('group_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('inviter_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('invitee_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('invitee_email')->nullable();

            $table->enum('status', ['pending', 'accepted', 'rejected'])
                ->default('pending');

            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->unique(['group_id', 'invitee_email']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_invitations');
    }
};
