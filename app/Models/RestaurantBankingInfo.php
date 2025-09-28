<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantBankingInfo extends Model
{
    use HasFactory;

    protected $table = 'restaurant_banking_info';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'restaurant_id',
        'bank_name',
        'account_number',
        'routing_number',
        'account_type',
        'account_holder_name',
        'tax_id',
        'tax_id_type',
        'bank_address',
        'bank_city',
        'bank_state',
        'bank_zip_code',
        'bank_country',
        'swift_code',
        'is_verified',
        'verified_at',
        'verification_notes',
        'is_active',
        'additional_info',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
        'additional_info' => 'array',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'account_number', // Por seguridad
    ];

    /**
     * Relationship with restaurant
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get masked account number for display
     *
     * @return string
     */
    public function getMaskedAccountNumberAttribute()
    {
        if (empty($this->account_number)) {
            return null;
        }

        $number = $this->account_number;
        $length = strlen($number);
        
        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return str_repeat('*', $length - 4) . substr($number, -4);
    }

    /**
     * Check if banking info is complete
     *
     * @return bool
     */
    public function isComplete()
    {
        return !empty($this->bank_name) &&
               !empty($this->account_number) &&
               !empty($this->routing_number) &&
               !empty($this->account_holder_name) &&
               !empty($this->tax_id);
    }

    /**
     * Check if banking info is verified
     *
     * @return bool
     */
    public function isVerified()
    {
        return $this->is_verified === true && !empty($this->verified_at);
    }

    /**
     * Mark as verified
     *
     * @param string $notes
     * @return void
     */
    public function markAsVerified($notes = null)
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Mark as unverified
     *
     * @param string $notes
     * @return void
     */
    public function markAsUnverified($notes = null)
    {
        $this->update([
            'is_verified' => false,
            'verified_at' => null,
            'verification_notes' => $notes,
        ]);
    }

    /**
     * Get account type options
     *
     * @return array
     */
    public static function getAccountTypes()
    {
        return [
            'checking' => 'Checking Account',
            'savings' => 'Savings Account',
            'business_checking' => 'Business Checking',
            'business_savings' => 'Business Savings',
        ];
    }

    /**
     * Get tax ID type options
     *
     * @return array
     */
    public static function getTaxIdTypes()
    {
        return [
            'ein' => 'EIN (Employer Identification Number)',
            'ssn' => 'SSN (Social Security Number)',
            'itin' => 'ITIN (Individual Taxpayer Identification Number)',
            'rfc' => 'RFC (Registro Federal de Contribuyentes)',
        ];
    }
}
