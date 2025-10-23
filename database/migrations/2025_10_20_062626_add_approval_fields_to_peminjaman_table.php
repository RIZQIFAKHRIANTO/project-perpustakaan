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
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->enum('status_approval', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->date('tanggal_request')->nullable()->after('status_approval');
            $table->date('tanggal_approval')->nullable()->after('tanggal_request');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null')->after('tanggal_approval');
            $table->text('catatan_admin')->nullable()->after('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['status_approval', 'tanggal_request', 'tanggal_approval', 'approved_by', 'catatan_admin']);
        });
    }
};
