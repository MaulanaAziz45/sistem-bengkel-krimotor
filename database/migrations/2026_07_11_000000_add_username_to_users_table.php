<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'username')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('username')->nullable()->after('name');
            });
        }

        $existingUsernames = [];

        DB::table('users')
            ->orderBy('id')
            ->select('id', 'name', 'email', 'username')
            ->chunkById(100, function ($users) use (&$existingUsernames) {
                foreach ($users as $user) {
                    if (! is_null($user->username) && $user->username !== '') {
                        $existingUsernames[] = $user->username;
                        continue;
                    }

                    $baseUsername = Str::slug($user->name ?: explode('@', $user->email)[0]);

                    if ($baseUsername === '') {
                        $baseUsername = 'user';
                    }

                    $username = $baseUsername;
                    $suffix = 1;

                    while (in_array($username, $existingUsernames, true)) {
                        $suffix++;
                        $username = $baseUsername.'-'.$suffix;
                    }

                    $existingUsernames[] = $username;

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['username' => $username]);
                }
            });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('username');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};