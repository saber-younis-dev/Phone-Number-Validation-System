<?php
// app/Http/Controllers/CustomerController.php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerFilterRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        private readonly CustomerService $customerService
    ) {}

    /**
     * Display customers with filtering and pagination
     */
    public function index(CustomerFilterRequest $request): View
    {
        $filters = $request->getFilters();

        $customers = $this->customerService->getPaginatedCustomers(
            $filters['country'],
            $filters['state']
        );

        $statistics = $this->customerService->getFilterStatistics(
            $filters['country'],
            $filters['state']
        );

        return view('customers.index', [
            'customers' => $customers,
            'availableCountries' => Customer::getAvailableCountries(),
            'countryCodeMappings' => Customer::getCountryCodeMappings(),
            'currentFilters' => $filters,
            'statistics' => $statistics
        ]);
    }
}
