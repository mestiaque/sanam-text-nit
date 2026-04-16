@extends(adminTheme().'layouts.app')

@section('title')
<title>{{ websiteTitle('Order Record Report') }}</title>
@endsection

@section('contents')
<div class="flex-grow-1">
    <div class="breadcrumb-area">
        <h1>Order Record Report</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
            <li class="item">Reports</li>
            <li class="item">Order Records</li>
        </ol>
    </div>

    {{-- STATISTICS CARDS --}}
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="mb-0">Total Orders</h5>
                    <h2 class="text-primary">{{ number_format($totals['total_orders'], 0) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="mb-0">Total Quantity</h5>
                    <h2 class="text-success">{{ number_format($totals['total_qty'], 0) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="mb-0">Total Bill Amount</h5>
                    <h2 class="text-warning">{{ number_format($totals['total_bill'], 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="mb-0">This Page Orders</h5>
                    <h2 class="text-info">{{ $orders->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-30">
        <div class="card-header">
            <h3>Filter & Search</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('orderRecord') }}" method="GET">
                <div class="row">
                    <div class="col-md-2 mb-3">
                        <label>Search</label>
                        <input type="text" name="search" value="{{ request()->search ?? '' }}"
                               placeholder="Order No, Style, Buyer..." class="form-control">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Buyer</label>
                        <select name="buyer_id" class="form-control">
                            <option value="">-- All Buyers --</option>
                            @foreach($buyers as $buyer)
                                <option value="{{ $buyer->id }}" {{ request()->buyer_id == $buyer->id ? 'selected' : '' }}>
                                    {{ $buyer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Merchant</label>
                        <select name="merchant_id" class="form-control">
                            <option value="">-- All Merchants --</option>
                            @foreach($merchants as $merchant)
                                <option value="{{ $merchant->id }}" {{ request()->merchant_id == $merchant->id ? 'selected' : '' }}>
                                    {{ $merchant->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">-- All Status --</option>
                            <option value="pending" {{ request()->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request()->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ request()->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancel" {{ request()->status == 'cancel' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>From Date</label>
                        <input type="date" name="startDate" value="{{ request()->startDate ?? '' }}" class="form-control">
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>To Date</label>
                        <input type="date" name="endDate" value="{{ request()->endDate ?? '' }}" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bx bx-search"></i> Search
                        </button>
                        <a href="{{ route('orderRecord') }}" class="btn btn-secondary btn-sm">
                            <i class="bx bx-reset"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-30">
        <div class="card-header">
            <h3>Order Records</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-dark text-white">
                    <tr>
                        <th width="6%">#</th>
                        <th width="12%">Order No</th>
                        <th width="14%">Buyer</th>
                        <th width="14%">Merchant</th>
                        <th width="12%">Style</th>
                        <th width="10%" class="text-right">Qty</th>
                        <th width="12%" class="text-right">Bill</th>
                        <th width="10%">Status</th>
                        <th width="12%">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                        <td>
                            <strong>{{ $order->order_no ?? '--' }}</strong><br>
                            <small class="text-muted">ID: {{ $order->id }}</small>
                        </td>
                        <td>
                            <strong>{{ $order->buyer_name ?? '--' }}</strong><br>
                            <small class="text-muted">{{ $order->buyer?->company_name ?? '--' }}</small>
                        </td>
                        <td>{{ $order->merchant_name ?? '--' }}</td>
                        <td>{{ $order->style_no ?? '--' }}</td>
                        <td class="text-right">{{ number_format($order->total_qty, 0) }}</td>
                        <td class="text-right">
                            <strong>{{ number_format($order->total_bill, 2) }}</strong>
                        </td>
                        <td>
                            @php
                                $statusBadge = [
                                    'temp' => 'secondary',
                                    'pending' => 'warning',
                                    'confirmed' => 'info',
                                    'completed' => 'success',
                                    'cancel' => 'danger',
                                ];
                                $class = $statusBadge[$order->status] ?? 'dark';
                            @endphp
                            <span class="badge badge-{{ $class }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td>{{ $order->created_at->format('d.m.Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bx bx-inbox" style="font-size:2rem;"></i><br>
                            No order records found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted">
                    Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }}
                    of {{ $orders->total() }} orders
                </span>
                <nav>
                    {{ $orders->links('pagination') }}
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .card {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
    }
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    .badge {
        padding: 0.35rem 0.65rem;
        font-size: 0.85rem;
    }
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('js')
<script>
    // Export to CSV functionality
    function exportToCSV() {
        let table = document.querySelector('.table');
        let csv = [];
        let rows = table.querySelectorAll('tr');

        rows.forEach(row => {
            let cols = row.querySelectorAll('td, th');
            let csvRow = [];
            cols.forEach(col => {
                csvRow.push(col.innerText);
            });
            csv.push(csvRow.join(','));
        });

        let csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
        let csvUrl = URL.createObjectURL(csvFile);
        let link = document.createElement('a');
        link.href = csvUrl;
        link.download = 'order_records_' + new Date().getTime() + '.csv';
        link.click();
    }

    // Print functionality
    function printReport() {
        window.print();
    }
</script>
@endpush
