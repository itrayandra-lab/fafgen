<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin','super_admin','content_manager') DEFAULT 'user'");
        // Set current admin as super_admin
        DB::table('users')->where('email', 'admin@beautylatory.local')->update(['role' => 'super_admin']);
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('user','admin','content_manager') DEFAULT 'user'");
    }
};
