# Merchandising Reports - Implementation Summary

## Created Reports

### 1. **Buyer-wise Statement Report**
- **Route:** `/admin/reports/buyer-statement` 
- **Name:** `buyerStatement`
- **Features:**
  - List all buyers with their orders
  - Search by buyer name, email, or company
  - Date range filtering (from/to date)
  - Collapsible order details for each buyer
  - Summary totals (Orders count, Total Qty, Total Bill)
  - Shows order status, style, merchant, and date

### 2. **Supplier/Creditor-wise Statement Report**
- **Route:** `/admin/reports/supplier-statement`
- **Name:** `supplierStatement`
- **Features:**
  - List all suppliers with their bills
  - Search by supplier name, email, or company
  - Date range filtering
  - Collapsible bill details
  - Shows bill title, description, amount, creator, and date
  - Summary totals (Suppliers count, Bills count, Total Amount)

### 3. **Order Record Report**
- **Route:** `/admin/reports/order-record`
- **Name:** `orderRecord`
- **Features:**
  - Main order records with comprehensive filtering
  - Search by order number, style, buyer, or merchant
  - Filter by buyer, merchant, status, and date range
  - Statistics cards showing totals
  - Pagination (25 records per page)
  - Status badges with color coding
  - Export to CSV and Print functionality

## Files Created/Modified

### Controller Methods Added:
```php
// File: app/Http/Controllers/Admin/MerchandisingController.php

// 1. Buyer Statement Report
public function buyerStatement(Request $r) { ... }

// 2. Supplier Statement Report
public function supplierStatement(Request $r) { ... }

// 3. Order Record Report
public function orderRecord(Request $r) { ... }
```

### Views Created:
1. `resources/views/admin/merchandising/reports/buyerStatement.blade.php`
2. `resources/views/admin/merchandising/reports/supplierStatement.blade.php`
3. `resources/views/admin/merchandising/reports/orderRecord.blade.php`

### Routes Added:
```php
// routes/web.php
Route::get('/reports/buyer-statement',[MerchandisingController::class,'buyerStatement'])->name('buyerStatement');
Route::get('/reports/supplier-statement',[MerchandisingController::class,'supplierStatement'])->name('supplierStatement');
Route::get('/reports/order-record',[MerchandisingController::class,'orderRecord'])->name('orderRecord');
```

## How to Access Reports

### Via URL:
- Buyer Statement: `http://yourapp.com/admin/reports/buyer-statement`
- Supplier Statement: `http://yourapp.com/admin/reports/supplier-statement`
- Order Record: `http://yourapp.com/admin/reports/order-record`

### Via Named Routes in Blade:
```blade
<!-- Buyer Report -->
<a href="{{ route('buyerStatement') }}">Buyer Statement</a>

<!-- Supplier Report -->
<a href="{{ route('supplierStatement') }}">Supplier Statement</a>

<!-- Order Record Report -->
<a href="{{ route('orderRecord') }}">Order Records</a>
```

## Menu Navigation Addition

To add these reports to your admin sidebar/menu, add this to your menu configuration:

```html
<li class="menu-item">
    <a href="#" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-book"></i>
        <div data-i18n="Reports">Reports</div>
    </a>
    <ul class="menu-sub">
        <li class="menu-item">
            <a href="{{ route('buyerStatement') }}" class="menu-link">
                <div data-i18n="Buyer Statement">Buyer Statement</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('supplierStatement') }}" class="menu-link">
                <div data-i18n="Supplier Statement">Supplier Statement</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('orderRecord') }}" class="menu-link">
                <div data-i18n="Order Records">Order Records</div>
            </a>
        </li>
    </ul>
</li>
```

## Filter Features

### Buyer Statement:
- **Search:** Buyer name, email, company name
- **Date Range:** From date to date
- **Output:** Count of orders, total quantity, total bill amount per buyer

### Supplier Statement:
- **Search:** Supplier name, email, company name
- **Date Range:** From date to date
- **Output:** Count of bills, total amount per supplier

### Order Record:
- **Search:** Order number, style, buyer, merchant
- **Buyer Filter:** Dropdown to select specific buyer
- **Merchant Filter:** Dropdown to select specific merchant
- **Status Filter:** Pending, Confirmed, Completed, Cancelled
- **Date Range:** From date to date
- **Statistics:** Total orders, total qty, total bill amount
- **Pagination:** 25 records per page
- **Export:** CSV export and print functionality

## Database Relationships Used

- `OrderDetail` - Main order records (buyer, merchant, style, qty, bill)
- `User` - Buyer and Supplier models
- `CreditorBill` - Supplier bills
- `OrderDetailItem` - Order line items

## Notes

- All views use the current admin theme template
- Reports are paginated for large datasets
- Date range filters are optional
- Collapsible details for better readability
- Summary cards for quick overview
- Status badges with Bootstrap color classes
- Responsive table design with mobile support

---

**Installation Complete!** All three reports are now ready to use.
