<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'device_id')) {
                $table->string('device_id')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'device_token')) {
                $table->string('device_token')->nullable()->after('device_id');
            }
            if (!Schema::hasColumn('users', 'is_blocked')) {
                $table->boolean('is_blocked')->default(false)->after('device_token');
            }
            if (!Schema::hasColumn('users', 'password_reset_verified_at')) {
                $table->timestamp('password_reset_verified_at')->nullable()->after('otp_expires_at');
            }
        });

        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'author')) {
                $table->string('author')->nullable()->after('description');
            }
        });

        Schema::table('course_buys', function (Blueprint $table) {
            if (!Schema::hasColumn('course_buys', 'trx_id')) {
                $table->string('trx_id')->nullable()->after('proof');
            }
        });

        Schema::table('custom_notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('custom_notifications', 'banner_id')) {
                $table->unsignedBigInteger('banner_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('custom_notifications', 'type')) {
                $table->unsignedTinyInteger('type')->default(1)->after('banner_id');
            }
        });

        if (!Schema::hasTable('login_attempts')) {
            Schema::create('login_attempts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('ip');
                $table->string('device_model')->nullable();
                $table->unsignedInteger('attempt')->default(1);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');

        Schema::table('custom_notifications', function (Blueprint $table) {
            $table->dropColumn(['banner_id', 'type']);
        });

        Schema::table('course_buys', function (Blueprint $table) {
            $table->dropColumn('trx_id');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('author');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['device_id', 'device_token', 'is_blocked', 'password_reset_verified_at']);
        });
    }
};
