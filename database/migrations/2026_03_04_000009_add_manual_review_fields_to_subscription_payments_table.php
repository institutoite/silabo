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
        Schema::table('subscription_payments', function (Blueprint $table): void {
            $table->string('proof_path', 255)->nullable()->after('status');
            $table->timestamp('proof_uploaded_at')->nullable()->after('proof_path');
            $table->foreignId('reviewed_by')->nullable()->after('paid_at')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            $table->text('review_notes')->nullable()->after('reviewed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn(['proof_path', 'proof_uploaded_at', 'reviewed_at', 'review_notes']);
        });
    }
};
