@extends('backend.layouts.app')

@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class=" align-items-center">
        <h1 class="h1 mt-3">{{translate('Seller wise stock report')}}</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
            <div class="card-body">

                <form id="filterForm" action="{{ route('warehouse-stock.transactions') }}" method="GET">

                    <div class="form-group row offset-lg-2">

                        <div class="col-md-2 mt-2">
                            <select name="trans_type" class="form-control form-control-lg">
                                <option value="all" {{ request('trans_type') == "all" ? 'selected' : '' }}>All</option>
                                <option value="outbound" {{ request('trans_type') == "outbound" ? 'selected' : '' }}>Outbound</option>
                                <option value="inbound" {{ request('trans_type') == "inbound" ? 'selected' : '' }}>Inbound</option>
                            </select>
                        </div>

                        <div class="col-md-4 mt-2">
                            <select name="product_id" class="form-control form-control-lg aiz-selectpicker" data-live-search="true">
                                <option value="">{{ translate('Filter by Products') }}</option>
                                @foreach ($products as $key => $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mt-2">
                            <select name="seller_id" class="form-control form-control-lg aiz-selectpicker" data-live-search="true">
                                <option value="">{{ translate('Filter by Sellers') }}</option>
                                @foreach ($sellers as $key => $seller)
                                <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                    {{ $seller->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5 mt-2">
                            <input type="text" class="form-control form-control-lg" id="startDate" value="{{ request('start_date') ? request('start_date') : '' }}" name="start_date" placeholder="Start Date" readonly>
                        </div>
                        <div class="col-md-5 mt-2">
                            <input type="text" class="form-control form-control-lg" id="endDate" value="{{ request('end_date') ? request('end_date') : '' }}" name="end_date" placeholder="End Date" readonly>
                        </div>

                    </div>
                    <div class="form-group row offset-lg-2">
                        <div class="col-md-2 my-2">
                            <button type="button" class="btn btn-primary" id="filterButton">{{ translate('Filter') }}</button>
                        </div>
                        <div class="col-md-2 my-2">
                            <button type="button" class="btn btn-secondary" id="resetButton">{{ translate('Reset') }}</button>
                        </div>
                        <div class="col-md-2 my-2">
                            <div onclick="DownloadData()"  class="btn btn-success">{{ translate('Export in Excel') }}</div>
                        </div>
                    </div>

                </form>

                <div class="table-responsive">
                    <table class="table table-bordered y mb-0">
                        <thead id="transactionsTable">
                            <tr>
                                <th>{{ translate('DIRISE SKU') }}</th>
                                <th>{{ translate('SKU') }}</th>
                                <th>{{ translate('Item Name') }}</th>
                                <th>{{ translate('Variant') }}</th>
                                <th>{{ translate('Source') }}</th>
                                <th>{{ translate('Description') }}</th>
                                <th>{{ translate('Open') }}</th>
                                <th>{{ translate('Close') }}</th>
                                <th>{{ translate('Out') }}</th>
                                <th>{{ translate('In') }}</th>
                                <th>{{ translate('In Stock') }}</th>
                                <th>{{ translate('Notes') }}</th>
                                <th>{{ translate('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsTableBody">
                            @forelse ($stocks as $transaction)
                                <tr>
                                    <td>{{ $transaction->product->dirise_sku ?? '' }}</td>
                                    <td>{{ $transaction->product->sku ?? '' }}</td>
                                    <td>{{ $transaction->product->name ?? '' }}</td>
                                    <td>{{ $transaction->variant ?? '' }}</td>
                                    <td>
                                        {{ ucwords(str_replace('_', ' ',$transaction->source)) }}
                                        <br>
                                        @if($transaction->source == 'seller_edit_variant' || $transaction->source == 'seller_add_variant' ||$transaction->source == 'seller_edit_product' ||$transaction->source == 'seller_add_product')
                                            ({{ $transaction->user->name }})
                                        @else
                                            (Admin)
                                        @endif
                                    </td>
                                    <td>{{  $transaction->description }}</td>
                                    <td>{{  $transaction->old_stock }}</td>
                                    <td>{{  $transaction->new_stock }}</td>
                                    <td>
                                        {{ $transaction->transaction_type == 'outbound' ? $transaction->quantity : 0 }}
                                    </td>
                                    <td>
                                        {{ $transaction->transaction_type == 'inbound' ? $transaction->quantity : 0 }}
                                    </td>
                                    <td>{{  $transaction->new_stock }}</td>
                                    <td>{{ $transaction->note ?? '' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->addHours(3)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Data Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="aiz-pagination mt-4">
                    <ul class="pagination">
                        {{ $stocks->appends(request()->input())->links() }}
                    </ul>
                </div>

            </div>
        </div>
    </div>

</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

<script>

$(document).ready(function() {

    // Initialize the start and end date pickers
    flatpickr("#startDate", {
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            // Update the minimum date for the end date picker when start date is selected
            $("#endDate").flatpickr({
                minDate: dateStr,
                dateFormat: "Y-m-d"
            });
        }
    });

    flatpickr("#endDate", {
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            // Ensure the end date is greater than or equal to the start date
            let startDate = $("#startDate").val();
            if (startDate && dateStr < startDate) {
                alert("End Date cannot be before Start Date.");
                $("#endDate").val(''); // Clear invalid end date
            }
        }
    });

    // Reset button click handler
    document.getElementById('resetButton').addEventListener('click', function() {
        // Reset all form fields
        const form = document.getElementById('filterForm');
        form.reset();

        // For selectpicker elements, we need to trigger a refresh
        if (typeof $.fn.selectpicker !== 'undefined') {
            $('.aiz-selectpicker').selectpicker('refresh');
        }

        // Clear date inputs specifically
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';

        // Submit the form to load results with reset values
        $('#filterButton').click();
    });

    // Filter button click event
    $('#filterButton').click(function() {

        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        const sellerId = $("select[name='seller_id']").val();
        const productId = $("select[name='product_id']").val();
        const trans_type = $("select[name='trans_type']").val();

        // Send the data to the backend via AJAX when filter button is clicked
        $.ajax({
            url: '{{ route("warehouse-stock.filterData") }}', // Your backend URL
            method: 'POST',
            data: {
                start_date: startDate,
                end_date: endDate,
                seller_id: sellerId,
                product_id: productId,
                trans_type: trans_type
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                let tableRows = '';
                let paginationLinks = '';

                if (response.stocks && response.stocks.data.length > 0) {

                    // Iterate through the stocks data and build rows
                    response.stocks.data.forEach(function(transaction) {

                        const dateObj = new Date(transaction.transaction_date);
                        const year = dateObj.getFullYear();
                        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
                        const day = String(dateObj.getDate()).padStart(2, '0');
                        const hours = String(dateObj.getHours()).padStart(2, '0');
                        const minutes = String(dateObj.getMinutes()).padStart(2, '0');
                        const formattedDate = `${year}-${month}-${day} ${hours}:${minutes}`;

                        tableRows += transaction ? `
                            <tr>
                                <!-- Product Dirise SKU (empty check with product check) -->
                                <td>${transaction.product?.dirise_sku ?? ''}</td>

                                <!-- Product SKU (empty check with product check) -->
                                <td>${transaction.product?.sku ?? ''}</td>

                                <!-- Product Name (empty check with product check) -->
                                <td>${transaction.product?.name ?? ''}</td>

                                <!-- Variant (empty check) -->
                                <td>${transaction.variant ?? ''}</td>

                                <!-- Source (empty check) -->
                                <td>
                                    ${transaction.source
                                        ? transaction.source.replace(/_/g, ' ').replace(/(^|\s)(\w)/g, (_, prefix, letter) => prefix + letter.toUpperCase())
                                        : ''}
                                    <br>
                                    ${
                                        ['seller_edit_variant', 'seller_add_variant', 'seller_edit_product', 'seller_add_product'].includes(transaction.source)
                                            ? `(${transaction.user?.name ?? 'Unknown User'})`
                                            : '(Admin)'
                                    }
                                </td>

                                <!-- Description (empty check) -->
                                <td>${transaction.description ?? ''}</td>

                                <!-- Stock Total (empty check) -->
                                <td>${transaction.old_stock ?? ''}</td>

                                <!-- Stock Remaining (empty check) -->
                                <td>${transaction.new_stock ?? ''}</td>

                                <!-- Quantity (Outbound) (only if outbound) -->
                                <td>${transaction.transaction_type === 'outbound' ? (transaction.quantity ?? 0) : 0}</td>

                                <!-- Quantity (Inbound) (only if inbound) -->
                                <td>${transaction.transaction_type === 'inbound' ? (transaction.quantity ?? 0) : 0}</td>

                                <!-- In Stock (empty check) -->
                                <td>${transaction.new_stock ?? ''}</td>

                                <!-- Note (empty check, defaults to 'No Note') -->
                                <td>${transaction.note ?? 'No Note'}</td>

                                <!-- Transaction Date (empty check) -->
                                <td>${formattedDate ?? ''}</td>
                            </tr>` : '';

                    });

                    // Replace the table body with the new rows
                    $('#transactionsTableBody').html(tableRows);

                    // Handle pagination links
                    if (response.stocks.links && response.stocks.links.length > 0) {
                        paginationLinks = response.stocks.links.map(link => {
                            if(link.url !== null)
                            {
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link" href="${link.url}&trans_type=`+trans_type+`&seller_id=`+sellerId+`&product_id=`+productId+`&start_date=`+startDate+`&end_date=`+endDate+`">${link.label}</a>
                                        </li>`;
                            }else{
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link disabled" href="javascript:void(0)" disabled>${link.label}</a>
                                        </li>`;
                            }
                        }).join('');

                        // Replace the pagination container with the new pagination links
                        $('.aiz-pagination .pagination').html(paginationLinks);
                    }else{
                        $('.aiz-pagination .pagination').html('');
                    }

                } else {
                    // If no data is found, display a message
                    $('#transactionsTableBody').html(`
                        <tr>
                            <td colspan="11" class="text-center">No transactions are made for filtered criteria.</td>
                        </tr>
                    `);
                    $('.aiz-pagination .pagination').html('');
                }

            },
            error: function(xhr, status, error) {
                alert('Error loading transactions.');
            }
        });

    });

});
</script>

<script>
function DownloadData() {

    var excel = new ExcelJS.Workbook();
    var sheet = excel.addWorksheet('Data');

    // Define styles
    const headerStyle = {
        font: { bold: true, size: 15, color: { argb: '0a4a66' } },
        alignment: { vertical: 'middle', horizontal: 'center' },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFB3C6E7' } }
    };

    const subHeaderStyle = {
        font: { bold: true, size: 11, color: { argb: '0a4a66' } },
        alignment: { vertical: 'middle', horizontal: 'center' },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'D8E0F3' } }
    };

    const bodyStyle = {
        font: { bold: true, size: 11, color: { argb: '0a4a66' } },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'D8E0F3' } },
        alignment: { vertical: 'middle', horizontal: 'center' }
    };

    const borderStyle = {
        top: { style: 'medium' },
        left: { style: 'medium' },
        bottom: { style: 'medium' },
        right: { style: 'medium' }
    };

    // Add top header
    const topHeaderRow = sheet.addRow(['Current Inventory Report']);
    sheet.mergeCells(`A${topHeaderRow.number}:L${topHeaderRow.number}`);
    topHeaderRow.getCell(1).style = headerStyle;
    topHeaderRow.height = 25;

    // Add column headers
    const headerRow = sheet.addRow([
        'DIRISE SKU',
        'SKU',
        'Item Name',
        'Variant',
        'Source',
        'Description',
        'Open',
        'Close',
        'Out',
        'In',
        'In Stock',
        'Notes'
    ]);
    headerRow.eachCell(cell => {
        cell.style = subHeaderStyle;
        cell.border = borderStyle;
    });
    headerRow.height = 20;

    // START GETTING DATA
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const sellerId = $("select[name='seller_id']").val();
    const productId = $("select[name='product_id']").val();
    const trans_type = $("select[name='trans_type']").val();

    // Ajax Request to Get Data
    $.ajax({
        url: '{{ route("warehouse-stock.ExcelData") }}', // Your backend URL
        method: 'GET',
        data: {
            start_date: startDate,
            end_date: endDate,
            seller_id: sellerId,
            product_id: productId,
            trans_type: trans_type
        },
        success: function(response) {

            if (response.ExcelStocksData && response.ExcelStocksData.length > 0) {

                // Iterate through the stocks data and build excel rows
                response.ExcelStocksData.forEach(function(transaction) {

                    let product = transaction.product || {};

                    // Populate the Excel file with data
                    const dataRow = sheet.addRow([
                        product.dirise_sku || '',
                        product.sku || '',
                        product.name || '',
                        transaction.variant || '',
                        (transaction.source || '').replace(/_/g, ' ').replace(/(^|\s)(\w)/g, (_, prefix, letter) => prefix + letter.toUpperCase()).trim(),
                        transaction.description || '',
                        transaction.old_stock || '',
                        transaction.new_stock || '',
                        transaction.transaction_type === 'outbound' ? transaction.quantity : 0,
                        transaction.transaction_type === 'inbound' ? transaction.quantity : 0,
                        transaction.new_stock || '',
                        transaction.note || '',
                    ]);

                    // Apply body styles
                    dataRow.eachCell(cell => {
                        cell.style = bodyStyle;
                        cell.border = borderStyle;
                    });
                });

            }

            // Set column width
            sheet.columns.forEach(function(column) {
                column.width = 25;
            });

            // Download the Excel file
            excel.xlsx.writeBuffer().then(function(data) {
                var blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = 'Transactions.xlsx';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
            });

        },
        error: function(xhr, status, error) {
            alert('Error Downloading Transactions!');
        }
    });
    // END GETTING DATA
}
</script>

@endsection
