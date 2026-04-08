<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn('email');

            $table->boolean('is_male')->nullable()->after('name');
            $table->string('email_hmac', 64)->unique()->after('is_male');
            $table->text('email_encrypted')->after('email_hmac');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['email_hmac']);
            $table->dropColumn(['email_hmac', 'email_encrypted', 'is_male']);

            $table->string('email')->unique()->after('name');
        });
    }
};
