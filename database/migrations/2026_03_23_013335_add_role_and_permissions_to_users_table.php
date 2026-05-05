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
        $table->string('role')->default('admin')->after('email'); // 'admin' or 'super_admin'
        $table->json('permissions')->nullable()->after('role');
        // permissions example:
        // {"create_drivers":true,"edit_drivers":true,"delete_drivers":false,"print_ids":true,"change_status":false}
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'permissions']);
    });
}
};
