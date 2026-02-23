<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crypto_balance_transactions', function (Blueprint $table) {
            $table->string('tx_hash', 128)->nullable()->after('reference');
            $table->string('status', 20)->default('completed')->after('tx_hash');
            $table->string('withdrawal_address')->nullable()->after('status');
        });

        Schema::table('crypto_balance_transactions', function (Blueprint $table) {
            $table->unique('tx_hash');
        });
    }

    public function down(): void
    {
        Schema::table('crypto_balance_transactions', function (Blueprint $table) {
            $table->dropUnique(['tx_hash']);
        });

        Schema::table('crypto_balance_transactions', function (Blueprint $table) {
            $table->dropColumn(['tx_hash', 'status', 'withdrawal_address']);
        });
    }
};
