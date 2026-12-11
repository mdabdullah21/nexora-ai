<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('initials', 4);
            $table->string('department');
            $table->string('team')->nullable();
            $table->string('role');
            $table->string('email')->unique();
            $table->string('status')->default('active'); // active, probation, on_leave
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // Annual, Sick, Casual
            $table->string('date_range');
            $table->unsignedInteger('days')->default(1);
            $table->string('reason')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('check_in')->nullable();
            $table->string('status'); // present, late, on_leave, absent
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('crm_deals', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('what');
            $table->string('stage'); // Lead, Contacted, Proposal, Negotiation, Won, Lost
            $table->decimal('amount_lakh', 8, 2);
            $table->string('owner_initials', 4)->default('TR');
            $table->string('next_step')->nullable();
            $table->string('next_color')->default('#5B6475');
            $table->timestamps();
        });

        Schema::create('ai_approvals', function (Blueprint $table) {
            $table->id();
            $table->string('action_code')->unique();
            $table->string('type');
            $table->string('type_bg')->default('#EEF0FF');
            $table->string('type_fg')->default('#4338CA');
            $table->string('when_label');
            $table->string('title');
            $table->string('subtitle');
            $table->text('why');
            $table->json('plan_items')->nullable();
            $table->string('changes_summary');
            $table->string('notifies_summary');
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_approvals');
        Schema::dropIfExists('crm_deals');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('employees');
    }
};
