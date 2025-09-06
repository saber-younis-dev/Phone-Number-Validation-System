<?php
// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Customer extends Model
{
    protected $table = 'customer';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'phone'
    ];

    /**
     * Country code to country name mapping
     */
    private static array $countryCodeMapping = [
        '+237' => 'Cameroon',
        '+251' => 'Ethiopia',
        '+212' => 'Morocco',
        '+258' => 'Mozambique',
        '+256' => 'Uganda'
    ];

    /**
     * Country validation rules with phone number patterns
     */
    private static array $countryValidationRules = [
        'Cameroon' => [
            'country_code' => '+237',
            'regex' => '/^\(237\)\s?[2368]\d{7,8}$/'
        ],
        'Ethiopia' => [
            'country_code' => '+251',
            'regex' => '/^\(251\)\s?[1-59]\d{8}$/'
        ],
        'Morocco' => [
            'country_code' => '+212',
            'regex' => '/^\(212\)\s?[5-9]\d{8}$/'
        ],
        'Mozambique' => [
            'country_code' => '+258',
            'regex' => '/^\(258\)\s?[28]\d{7,8}$/'
        ],
        'Uganda' => [
            'country_code' => '+256',
            'regex' => '/^\(256\)\s?\d{9}$/'
        ]
    ];

    /**
     * Extract country code from phone number with parentheses format
     */
    public function extractCountryCodeFromNumber(): ?string
    {
        if (preg_match('/\((\d+)\)/', $this->phone, $matches)) {
            return '+' . $matches[1];
        }
        return null;
    }

    /**
     * Get country by country code
     */
    public static function getCountryByCode(string $countryCode): string
    {
        return self::$countryCodeMapping[$countryCode] ?? 'Unknown';
    }

    /**
     * Get country based on extracted country code
     */
    public function getCountryAttribute(): string
    {
        $countryCode = $this->extractCountryCodeFromNumber();

        if ($countryCode) {
            return self::getCountryByCode($countryCode);
        }

        return 'Unknown';
    }

    /**
     * Get country code from phone number
     */
    public function getCountryCodeAttribute(): string
    {
        return $this->extractCountryCodeFromNumber() ?? '';
    }

    /**
     * Get clean phone number without country code and parentheses
     */
    public function getCleanPhoneNumberAttribute(): string
    {
        $cleanNumber = preg_replace('/^\(\d+\)\s?/', '', $this->phone);
        return trim($cleanNumber);
    }

    /**
     * Check if phone number is valid based on country-specific regex
     */
    public function getIsValidAttribute(): bool
    {
        $country = $this->country;

        if ($country === 'Unknown') {
            return false;
        }

        $rules = self::$countryValidationRules[$country] ?? null;

        if (!$rules) {
            return false;
        }

        return preg_match($rules['regex'], $this->phone) === 1;
    }

    /**
     * Get validation state (OK/NOK)
     */
    public function getStateAttribute(): string
    {
        return $this->is_valid ? 'OK' : 'NOK';
    }

    /**
     * Scope to filter by country
     */
    public function scopeByCountry(Builder $query, ?string $country): Builder
    {
        if ($country && $country !== '') {
            $rules = self::$countryValidationRules[$country] ?? null;
            if ($rules) {
                $countryCode = ltrim($rules['country_code'], '+');
                return $query->where('phone', 'LIKE', "({$countryCode})%");
            }
        }
        return $query;
    }

    /**
     * FIXED: Scope to filter by validation state
     * Using PHP-based filtering instead of database regex (more reliable)
     */
    public function scopeByValidationState(Builder $query, ?string $state): Builder
    {
        // We'll handle this filtering in the service layer instead
        // to ensure it works properly with all database systems
        return $query;
    }

    /**
     * Get available countries
     */
    public static function getAvailableCountries(): array
    {
        return array_keys(self::$countryValidationRules);
    }

    /**
     * Get all country code mappings
     */
    public static function getCountryCodeMappings(): array
    {
        return self::$countryCodeMapping;
    }
}
