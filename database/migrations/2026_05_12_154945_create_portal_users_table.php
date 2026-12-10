<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_users', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id');
            $table->string('password', 255);
            $table->boolean('is_active')->default(true);
            $table->dateTime('last_login')->nullable();
            $table->dateTime('password_changed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_users');
    }
};