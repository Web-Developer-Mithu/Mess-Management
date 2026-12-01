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
        \App\Models\User::updateOrCreate(
            ['email' => 'mdmithurahman40@gmail.com'],
            [
                'name' => 'Md. Mithu Rahman',
                'password' => \Illuminate\Support\Facades\Hash::make('Mithu@1713183575'),
                'role' => \App\Models\User::ROLE_SUPER_ADMIN,
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
