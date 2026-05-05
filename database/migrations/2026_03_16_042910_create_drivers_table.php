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
        Schema::create('drivers', function (Blueprint $table) {

$table->id();

$table->string('id_number')->unique();
$table->string('qr_code')->nullable();

$table->string('first_name');
$table->string('middle_name')->nullable();
$table->string('last_name');

$table->date('birth_date');
$table->string('sex');
$table->string('civil_status');

$table->string('contact_number');
$table->string('address');
$table->string('barangay');

$table->string('license_number');
$table->date('license_expiration');

$table->string('toda')->nullable();
$table->string('body_number');

$table->string('plate_number');
$table->string('franchise_number')->nullable();
$table->string('vehicle_model')->nullable();

$table->date('id_issue_date');
$table->date('id_expiration_date');

$table->string('photo')->nullable();

$table->enum('status',['active','expired','suspended'])->default('active');

$table->string('emergency_name')->nullable();
$table->string('emergency_relationship')->nullable();
$table->string('emergency_contact')->nullable();

$table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
