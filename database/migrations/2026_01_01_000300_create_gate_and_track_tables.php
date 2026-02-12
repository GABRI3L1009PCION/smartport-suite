<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->index();
            $table->string('status')->default('scheduled')->index();
            $table->string('truck_plate')->index();
            $table->string('driver_name');
            $table->string('container_number')->nullable()->index();
            $table->timestamp('appointment_at')->index();
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->json('documents')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'reference']);
        });

        Schema::create('container_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('container_number')->index();
            $table->string('event_type')->index();
            $table->string('location')->index();
            $table->string('status')->index();
            $table->timestamp('event_at')->index();
            $table->string('source')->default('system');
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index(['tenant_id', 'container_number', 'event_at']);
        });

        Schema::create('container_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('container_number')->index();
            $table->string('current_location')->index();
            $table->string('current_status')->index();
            $table->timestamp('last_event_at')->index();
            $table->json('attributes')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'container_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('container_snapshots');
        Schema::dropIfExists('container_events');
        Schema::dropIfExists('gate_appointments');
    }
};
