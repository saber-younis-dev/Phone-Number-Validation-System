<!-- resources/views/customers/index.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Numbers Management</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 300;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .content {
            padding: 30px;
        }

        .statistics {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .statistics strong {
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 6px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 5px;
        }

        .filters {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }

        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-select:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        .form-select:hover {
            border-color: #ced4da;
        }

        .info-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            cursor: help;
            flex-shrink: 0;
        }

        .btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f8f9fa;
        }

        tbody tr:nth-child(even) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .state-ok {
            color: #28a745;
            font-weight: bold;
            background: rgba(40, 167, 69, 0.1);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }

        .state-nok {
            color: #dc3545;
            font-weight: bold;
            background: rgba(220, 53, 69, 0.1);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }

        .country-code {
            background: #e3f2fd;
            color: #1976d2;
            padding: 6px 10px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        .phone-number {
            font-family: 'Courier New', monospace;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-top: 1px solid #e9ecef;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 14px;
        }

        .pagination-nav {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            padding: 10px 16px;
            border: 2px solid #e9ecef;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: #495057;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .nav-btn:hover:not(.disabled) {
            border-color: #4facfe;
            color: #4facfe;
            transform: translateY(-1px);
        }

        .nav-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .country-name {
            font-weight: 600;
            color: #495057;
        }

        @media (max-width: 768px) {
            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                min-width: auto;
            }

            .header h1 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 12px;
            }

            .pagination {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📱 Phone Numbers</h1>
    </div>

    <div class="content">
        <!-- Enhanced Statistics -->
        <div class="statistics">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($statistics['total_count']) }}</span>
                    <span class="stat-label">Total Records</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($statistics['valid_count']) }}</span>
                    <span class="stat-label">Valid Numbers</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ number_format($statistics['invalid_count']) }}</span>
                    <span class="stat-label">Invalid Numbers</span>
                </div>
            </div>
        </div>

        <!-- Enhanced Filters -->
        <form method="GET" action="{{ route('customers.index') }}" class="filters">
            <div class="filter-group">
                <label for="country" class="filter-label">Select Country</label>
                <select name="country" id="country" class="form-select" onchange="this.form.submit()">
                    <option value="">All Countries</option>
                    @foreach($availableCountries as $country)
                        <option value="{{ $country }}"
                            {{ $currentFilters['country'] === $country ? 'selected' : '' }}>
                            {{ $country }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="state" class="filter-label">Validation State</label>
                <div class="info-container">
                    <select name="state" id="state" class="form-select" onchange="this.form.submit()">
                        <option value="">All Numbers</option>
                        <option value="valid" {{ $currentFilters['state'] === 'valid' ? 'selected' : '' }}>
                            ✅ Valid Only
                        </option>
                        <option value="invalid" {{ $currentFilters['state'] === 'invalid' ? 'selected' : '' }}>
                            ❌ Invalid Only
                        </option>
                    </select>
                    <div class="info-icon" title="Filter by phone number validation status">i</div>
                </div>
            </div>

            @if($currentFilters['country'] || $currentFilters['state'])
                <div class="filter-group">
                    <a href="{{ route('customers.index') }}" class="btn">🗑️ Clear Filters</a>
                </div>
            @endif
        </form>

        <!-- Enhanced Table -->
        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>🌍 Country</th>
                    <th>📊 State</th>
                    <th>🔢 Country Code</th>
                    <th>📞 Phone Number</th>
                </tr>
                </thead>
                <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td class="country-name">{{ $customer->country }}</td>
                        <td>
                                    <span class="{{ $customer->is_valid ? 'state-ok' : 'state-nok' }}">
                                        {{ $customer->state }}
                                    </span>
                        </td>
                        <td>
                            <span class="country-code">{{ $customer->country_code }}</span>
                        </td>
                        <td class="phone-number">{{ $customer->clean_phone_number }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            <div class="empty-state-icon">📵</div>
                            <h3>No phone numbers found</h3>
                            <p>Try adjusting your search criteria</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Enhanced Pagination -->
        <div class="pagination">
            <div class="pagination-info">
                @if($customers->total() > 0)
                    Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }}
                    of {{ number_format($customers->total()) }} results
                @else
                    No results found
                @endif
            </div>

            <div class="pagination-nav">
                @if($customers->onFirstPage())
                    <span class="nav-btn disabled">← Previous</span>
                @else
                    <a href="{{ $customers->previousPageUrl() }}" class="nav-btn">← Previous</a>
                @endif

                @if($customers->hasMorePages())
                    <a href="{{ $customers->nextPageUrl() }}" class="nav-btn">Next →</a>
                @else
                    <span class="nav-btn disabled">Next →</span>
                @endif
            </div>
        </div>
    </div>
</div>
</body>
</html>
