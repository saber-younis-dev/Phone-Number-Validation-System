<?php
// app/Services/CustomerService.php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;

class CustomerService
{
    private const ITEMS_PER_PAGE = 10;

    /**
     * Get paginated customers with filters (FIXED validation filtering)
     */
    public function getPaginatedCustomers(
        ?string $country = null,
        ?string $state = null,
        int $perPage = self::ITEMS_PER_PAGE
    ): LengthAwarePaginator {
        // Get base query with country filter
        $query = Customer::query()->byCountry($country);

        // Get all records first
        $allCustomers = $query->get();

        // Filter by validation state in PHP (more reliable)
        if ($state === 'valid') {
            $filteredCustomers = $allCustomers->filter(function ($customer) {
                return $customer->is_valid;
            });
        } elseif ($state === 'invalid') {
            $filteredCustomers = $allCustomers->filter(function ($customer) {
                return !$customer->is_valid;
            });
        } else {
            $filteredCustomers = $allCustomers;
        }

        // Sort the results
        $sortedCustomers = $filteredCustomers->sortBy(['country', 'phone'])->values();

        // Manual pagination
        $currentPage = request()->get('page', 1);
        $total = $sortedCustomers->count();
        $offset = ($currentPage - 1) * $perPage;
        $items = $sortedCustomers->slice($offset, $perPage);

        return new Paginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
    }

    /**
     * Get filter statistics (FIXED)
     */
    public function getFilterStatistics(?string $country = null, ?string $state = null): array
    {
        $query = Customer::query()->byCountry($country);
        $customers = $query->get();

        // Filter by validation state if specified
        if ($state === 'valid') {
            $customers = $customers->filter(function ($customer) {
                return $customer->is_valid;
            });
        } elseif ($state === 'invalid') {
            $customers = $customers->filter(function ($customer) {
                return !$customer->is_valid;
            });
        }

        $validCount = $customers->filter(function ($customer) {
            return $customer->is_valid;
        })->count();

        return [
            'total_count' => $customers->count(),
            'valid_count' => $validCount,
            'invalid_count' => $customers->count() - $validCount,
        ];
    }
}
