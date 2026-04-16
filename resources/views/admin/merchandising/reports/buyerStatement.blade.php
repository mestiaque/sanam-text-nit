@extends(adminTheme().'layouts.app')

@section('title')
<title>{{ websiteTitle('Buyer-wise Statement') }}</title>
@endsection

@section('contents')
<div class="flex-grow-1">
    <div class="breadcrumb-area">
        <h1>Buyer-wise Statement</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
            <li class="item">Reports</li>
            <li class="item">Buyer-wise Statement</li>
        </ol>
    </div>

    <div class="card mb-30">
        <div class="card-header">
            <h3>Filter & Search</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('buyerStatement') }}" method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label>Search Buyer</label>
                    <input type="text" name="search" value="{{ request()->search ?? '' }}"
                           placeholder="Name, Email, Company" class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label>From Date</label>
                    <input type="date" name="startDate" value="{{ request()->startDate ?? '' }}" class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label>To Date</label>
                    <input type="date" name="endDate" value="{{ request()->endDate ?? '' }}" class="form-control">
                </div>

                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-Block w-100">
                        <i class="bx bx-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-30">
        <div class="card-header">
            <h3>Buyer Statement Report</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-dark text-white">
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Buyer Name</th>
                        <th width="18%">Company</th>
                        <th width="20%">Email</th>
                        <th width="10%">Country</th>
                        <th width="10%" class="text-right">Orders</th>
                        <th width="12%" class="text-right">Total Qty</th>
                        <th width="15%" class="text-right">Total Bill</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statement as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item['buyer_name'] }}</strong></td>
                        <td>{{ $item['company_name'] ?? '--' }}</td>
                        <td>{{ $item['email'] ?? '--' }}</td>
                        <td>{{ $item['country'] ?? '--' }}</td>
                        <td class="text-right">
                            <span class="badge badge-primary">{{ $item['orders_count'] }}</span>
                        </td>
                        <td class="text-right">{{ number_format($item['total_qty'], 0) }}</td>
                        <td class="text-right"><strong>{{ number_format($item['total_bill'], 2) }}</strong></td>
                        <td>
                            <button class="btn btn-sm btn-info" data-toggle="collapse"
                                    data-target="#orders-{{ $item['buyer_id'] }}" title="View Orders">
                                <i class="bx bx-chevron-down"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Collapsible Orders Detail -->
                    <tr class="collapse border-top-0" id="orders-{{ $item['buyer_id'] }}">
                        <td colspan="9">
                            <table class="table table-sm table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="10%">Order No</th>
                                        <th width="15%">Style</th>
                                        <th width="15%">Merchant</th>
                                        <th width="12%" class="text-right">Qty</th>
                                        <th width="15%" class="text-right">Bill Amount</th>
                                        <th width="12%">Status</th>
                                        <th width="15%">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item['orders'] as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_no ?? '--' }}</strong></td>
                                        <td>{{ $order->style_no ?? '--' }}</td>
                                        <td>{{ $order->merchant_name ?? '--' }}</td>
                                        <td class="text-right">{{ number_format($order->total_qty, 0) }}</td>
                                        <td class="text-right">{{ number_format($order->total_bill, 2) }}</td>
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
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bx bx-inbox" style="font-size:2rem;"></i><br>
                            No buyer records found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Footer -->
        @if(count($statement) > 0)
        <div class="card-footer bg-light">
            <div class="row">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr>
                            <th width="50%">Total Buyers:</th>
                            <td class="text-right"><strong>{{ count($statement) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Orders:</th>
                            <td class="text-right"><strong>{{ collect($statement)->sum('orders_count') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Quantity:</th>
                            <td class="text-right"><strong>{{ number_format(collect($statement)->sum('total_qty'), 0) }}</strong></td>
                        </tr>
                        <tr class="bg-primary text-white">
                            <th>Grand Total Bill:</th>
                            <td class="text-right"><strong>{{ number_format(collect($statement)->sum('total_bill'), 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
    // Print functionality
    function printStatement() {
        window.print();
    }
</script>
@endpush
