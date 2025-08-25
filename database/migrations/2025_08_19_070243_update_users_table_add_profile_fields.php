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
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name')->after('id');
            $table->string('address')->nullable()->after('full_name');
            $table->string('phone')->nullable()->after('address');
            $table->string('country')->nullable()->after('phone');
            $table->string('company_name')->nullable()->after('country');
            $table->string('role')->default('user')->after('company_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'address',
                'phone',
                'country',
                'company_name',
                'role',
            ]);

            // nếu bạn muốn bỏ unique email thì rollback lại
            // $table->string('email')->change();
        });
    }
};
