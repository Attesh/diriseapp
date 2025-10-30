<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    use HasFactory;
        protected $table = "vendor_profile";

    protected $fillable = [
        'id',
        'user_id',
        'supplier_code',
        'business_email',
        'work_email',
        'payment_certificate',
        'owner_name',
        'company_name',
        'store_name',
        'commercial_license',
        'memorandum_of_association',
        'ceo_name',
        'home_address',
        'partners',
        'work_address',
        'ministy_of_commerce',
        'original_civil_information',
        'signature_approval',
        'company_bank_account',
        'id_proof',
        'business_number',
        'tax_number',
        'account_number',
        'ibn_number',
        'bank_name',
        'account_holder_name',
        'is_complete',
        'partner_name',
        'store_number',
        'label1',
        'label2',
        'verification_type',
        'verification_date',
        'verification_mode_type',
        'verification_mode',
        'verification_schedule'
    ];

}