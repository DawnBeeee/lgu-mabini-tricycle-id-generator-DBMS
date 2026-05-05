<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    // Add all fields that you want to mass-assign here
    protected $fillable = [
    'id_number',
    'qr_code',
    'first_name',
    'middle_name',
    'last_name',
    'birth_date',
    'sex',
    'civil_status',
    'contact_number',
    'emergency_contact_name',
    'emergency_contact_number',
    'emergency_contact_relation',
    'address',
    'barangay',
    'license_number',
    'license_expiration',
    'toda',
    'body_number',
    'plate_number',
    'franchise_number',
    'vehicle_model',
    'id_issue_date',
    'id_expiration_date',
    'photo',
    'status',
];
}