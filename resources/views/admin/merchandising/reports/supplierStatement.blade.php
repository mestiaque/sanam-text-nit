@extends(adminTheme().'layouts.app')

@section('title')
<title>{{ websiteTitle('Supplier/Creditor-wise Statement') }}</title>
@endsection

@section('contents')
<div class="flex-grow-1">
    <div class="breadcrumb-area">
        <h1>Supplier/Creditor-wise Statement</h1>
        <ol class="breadcrumb">
            <li class="item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
            <li class="item">Reports</li>
            <li class="item">Supplier Statement</li>
        </ol>
    </div>

    <div class="card mb-30">
        <div class="card-header">
            <h3>Filter & Search</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('supplierStatement') }}" method="GET" class="row">
                <div class="col-md-3 mb-3">
                    <label>Search Supplier</label>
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
            <h3>Supplier/Creditor Statement Report</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="bg-dark text-white">
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Supplier Name</th>
                        <th width="18%">Company</th>
                        <th width="20%">Email</th>
                        <th width="10%">Country</th>
                        <th width="10%" class="text-right">Bills</th>
                        <th width="15%" class="text-right">Total Amount</th>
                        <th width="10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statement as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item['supplier_name'] }}</strong></td>
                        <td>{{ $item['company_name'] ?? '--' }}</td>
                        <td>{{ $item['email'] ?? '--' }}</td>
                        <td>{{ $item['country'] ?? '--' }}</td>
                        <td class="text-right">
                            <span class="badge badge-success">{{ $item['bills_count'] }}</span>
                        </td>
                        <td class="text-right"><strong>{{ number_format($item['total_amount'], 2) }}</strong></td>
                        <td>
                            <button class="btn btn-sm btn-info" data-toggle="collapse"
                                    data-target="#bills-{{ $item['supplier_id'] }}" title="View Bills">
                                <i class="bx bx-chevron-down"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Collapsible Bills Detail -->
                    <tr class="collapse border-top-0" id="bills-{{ $item['supplier_id'] }}">
                        <td colspan="8">
                            <table class="table table-sm table-borderless mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="20%">Bill Title</th>
                                        <th width="40%">Description</th>
                                        <th width="15%" class="text-right">Amount</th>
                                        <th width="15%">Created By</th>
                                        <th width="15%">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item['bills'] as $bill)
                                    <tr>
                                        <td><strong>{{ $bill->title ?? '--' }}</strong></td>
                                        <td>{{ Str::limit($bill->description ?? '--', 50) }}</td>
                                        <td class="text-right">{{ number_format($bill->amount, 2) }}</td>
                                        <td>{{ $bill->createdBy?->name ?? '--' }}</td>
                                        <td>{{ $bill->created_at->format('d.m.Y H:i') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="2" class="text-right">Subtotal:</td>
                                        <td class="text-right">{{ number_format($item['bills']->sum('amount'), 2) }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bx bx-inbox" style="font-size:2rem;"></i><br>
                            No supplier records found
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
                            <th width="50%">Total Suppliers:</th>
                            <td class="text-right"><strong>{{ count($statement) }}</strong></td>
                        </tr>
                        <tr>
                            <th>Total Bills:</th>
                            <td class="text-right"><strong>{{ collect($statement)->sum('bills_count') }}</strong></td>
                        </tr>
                        <tr class="bg-warning">
                            <th>Grand Total Amount:</th>
                            <td class="text-right"><strong>{{ number_format(collect($statement)->sum('total_amount'), 2) }}</strong></td>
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
    function printStatement() {
        window.print();
    }
</script>
@endpush
