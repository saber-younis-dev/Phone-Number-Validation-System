<?php
namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'country' => [
                'nullable',
                'string',
                Rule::in(Customer::getAvailableCountries())
            ],
            'state' => [
                'nullable',
                'string',
                Rule::in(['valid', 'invalid'])
            ]
        ];
    }

    /**
     * Get validated filters
     */
    public function getFilters(): array
    {
        return [
            'country' => $this->input('country'),
            'state' => $this->input('state')
        ];
    }
}
