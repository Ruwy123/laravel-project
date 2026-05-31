<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_updates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->text('remark')->nullable();
            $table->timestamp('performed_at')->index();
            $table->string('updater_name');
            $table->string('updater_email');
            $table->string('updater_phone')->nullable();
            $table->string('updater_role')->nullable();
            $table->string('updater_team')->nullable();
            $table->timestamps();

            $table->index(['status', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_updates');
    }
};
