<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            $table->uuid('voucher_id')->nullable()->after('payment_id');
            $table->decimal('discount_amount', 12, 2)->default(0)->after('voucher_id');
            $table->boolean('apply_voucher')->default(false)->after('discount_amount');

            $table->foreign('voucher_id')->references('id')->on('vouchers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('user_memberships', function (Blueprint $table) {
            $table->dropForeign(['voucher_id']);
            $table->dropColumn(['voucher_id', 'discount_amount', 'apply_voucher']);
        });
    }
};
