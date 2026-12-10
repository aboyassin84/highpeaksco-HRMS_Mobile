<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_push_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('endpoint', 500)->unique();
            $table->string('p256dh');
            $table->string('auth');
            $table->string('user_agent')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('employee_id');
            $table->index('is_active');
        });

        Schema::create('portal_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('body');
            $table->string('url')->nullable();
            $table->json('data')->nullable();
            $table->json('project_ids')->nullable();
            $table->json('department_ids')->nullable();
            $table->json('employee_ids')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('portal_notification_recipients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('notification_id');
            $table->unsignedBigInteger('employee_id');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->string('fail_reason')->nullable();
            $table->timestamps();
            $table->unique(['notification_id', 'employee_id'], 'pnr_notification_employee_unique');
            $table->index('employee_id');
            $table->foreign('notification_id', 'pnr_notification_fk')
                ->references('id')
                ->on('portal_notifications')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_notification_recipients');
        Schema::dropIfExists('portal_notifications');
        Schema::dropIfExists('portal_push_subscriptions');
    }
};
