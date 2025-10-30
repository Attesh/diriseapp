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
                <form id="filterForm" action="{{ route('warehouse-stock.inventory-reports') }}" method="GET">
                    <div class="form-group row offset-lg-2">

                        <div class="col-md-5 mt-2">
                            <select name="seller_id" class="form-control form-control-lg aiz-selectpicker"
                                data-live-search="true">
                                <option value="">{{ translate('Filter by Sellers') }}</option>
                                @foreach ($sellers as $key => $seller)
                                <option value="{{ $seller->id }}" {{ request('seller_id')==$seller->id ? 'selected' : ''
                                    }}>
                                    {{ $seller->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5 mt-2">
                            <select name="report_type" class="form-control form-control-lg">
                                <option value="pieces" selected>{{ translate('By Pieces') }}</option>
                                <option value="cartons">{{ translate('By Cartons') }}</option>
                            </select>
                        </div>

                        <div class="col-md-5 mt-2">
                            <input type="text" class="form-control form-control-lg" id="startDate"
                                value="{{ request('start_date') ? request('start_date') : '' }}" name="start_date"
                                placeholder="Start Date (Storage Size)" readonly>
                        </div>
                        <div class="col-md-5 mt-2">
                            <input type="text" class="form-control form-control-lg" id="endDate"
                                value="{{ request('end_date') ? request('end_date') : '' }}" name="end_date"
                                placeholder="End Date (Storage Size)" readonly>
                        </div>

                        <div class="col-md-10 mt-2">
                            <input type="text" class="form-control form-control-lg" id="transaction_date"
                                value="{{ request('transaction_date') ? request('transaction_date') : '' }}"
                                name="transaction_date" placeholder="Date Filter for Quantity" readonly>
                        </div>

                    </div>
                    <div class="form-group row offset-lg-2">
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" id="filterButton">{{ translate('Filter')
                                }}</button>
                        </div>
                        <div class="col-md-0">
                            <div onclick="DownloadData()" class="btn btn-success">{{ translate('Export in Excel') }}
                            </div>
                        </div>
                    </div>
            </div>

            </form>

            <div id="dataProducts">

            </div>

            <div class="table-responsive">
                <table class="table table-bordered y mb-0">
                    <thead id="transactionsTable">
                        <tr>
                            <th>{{ translate('ID') }}</th>
                            <th>{{ translate('DIRISE SKU') }}</th>
                            <th>{{ translate('Client SKU') }}</th>
                            <th>{{ translate('Item Name') }}</th>
                            <th>{{ translate('Item Description') }}</th>
                            <th>{{ translate('Quantity') }}</th>
                            <th>{{ translate('Stock Alert') }}</th>
                            <th>{{ translate('Selling Price') }}</th>
                            <th>{{ translate('Weight') }}</th>
                            <th id='clen'>{{ translate('Length') }}</th>
                            <th id='cwid'>{{ translate('Width') }}</th>
                            <th id='chei'>{{ translate('Height') }}</th>
                            <th id='ccbm'>{{ translate('Piece CBM') }}</th>
                            <th id='ctcbm'>{{ translate('Total Pieces CBM') }}</th>
                            <th>{{ translate('Storage Size') }}</th>
                            <th>{{ translate('Occupied CBM') }}</th>
                            <th>{{ translate('Rate') }}</th>
                            <th>{{ translate('Price') }}</th>
                            <th>{{ translate('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        @php
                        $i = request('page') ? (request('page')*50)-49 : 1;
                        $total = 0;
                        @endphp
                        @forelse ($products as $product)
                        <tr>
                            <td>{{ $i }}</td>
                            <td>{{ $product->dirise_sku }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->storage_size->description ?? '' }}</td>
                            <td>{{ $qty = $product->calculated_qty ?? ($product->products_stocks->qty ?? 0) }}</td>
                            <td>{{ $product->low_stock_qunatity }}</td>
                            <td>{{ $product->unit_price }}</td>
                            <td>{{ $product->weight }}</td>
                            <td>{{ $length = $product->storage_size->length ?? 0 }}</td>
                            <td>{{ $width = $product->storage_size->width ?? 0 }}</td>
                            <td>{{ $height = $product->storage_size->height ?? 0 }}</td>
                            <td>{{ $piece_cbm = ($length*$width*$height)/1000000 }}</td>
                            <td>{{ $total_pieces_cbm = $piece_cbm * $qty }}</td>
                            <td>{{ $storage_size = round($total_pieces_cbm + ($total_pieces_cbm *
                                ($product->storage_size->perc ?? 0) ), 3 ) }}</td>
                            <td>{{ $occupied_cbm = ceil($storage_size) }}</td>
                            <td>{{ $rate = 10 }}</td>
                            <td>KWD {{ $gt = round($occupied_cbm * $rate, 3) }}</td>
                            <td>{{ $product->storage_size->note ?? '' }}</td>
                            @php
                            $total += $gt;
                            @endphp
                        </tr>
                        @php
                        $i++;
                        @endphp
                        @empty
                        <tr>
                            <td colspan="19" class="text-center">No Data Found</td>
                        </tr>
                        @endforelse
                        <tr>
                            <td colspan="19" style="text-align:right;">
                                <h5>Total: KWD {{ $total }}</h5>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="aiz-pagination mt-4">
                <ul class="pagination">
                    {{ $products->appends(request()->input())->links() }}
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
                $("#endDate").val('');
            }
        }
    });

    flatpickr("#transaction_date", {
        dateFormat: "Y-m-d"
    });

    // Filter button click event
    $('#filterButton').click(function() {

        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        const transaction_date = $('#transaction_date').val();
        const sellerId = $("select[name='seller_id']").val();
        const report_type = $("select[name='report_type']").val();

        // Send the data to the backend via AJAX when filter button is clicked
        $.ajax({
            url: '{{ route("warehouse-stock.filterReportsData") }}',
            method: 'POST',
            data: {
                start_date: startDate,
                end_date: endDate,
                transaction_date: transaction_date,
                seller_id: sellerId
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {

                let tableRows = '';
                let paginationLinks = '';

                // alert(JSON.stringify(response, null, 2));

                if (response.products.data && response.products.data.length > 0) {

                    var i = 1;
                    var total = 0; // Initialize total

                    let tableRows = "";

                    response.products.data.forEach(function(product) {
                        const pro_qty = product.calculated_qty !== null && product.calculated_qty !== undefined
                            ? product.calculated_qty
                            : (product.products_stocks ? product.products_stocks.qty : 0);

                        let perc, length, width, height;

                        if (report_type == 'pieces') {
                            perc = product?.storage_size?.perc ?? 0;
                            length = product?.storage_size?.length ?? 0;
                            width = product?.storage_size?.width ?? 0;
                            height = product?.storage_size?.height ?? 0;
                            document.getElementById('clen').innerHTML = "{{ translate('Length') }}";
                            document.getElementById('cwid').innerHTML = "{{ translate('Width') }}";
                            document.getElementById('chei').innerHTML = "{{ translate('Height') }}";
                            document.getElementById('ccbm').innerHTML = "{{ translate('Piece CBM') }}";
                            document.getElementById('ctcbm').innerHTML = "{{ translate('Total Pieces CBM') }}";
                        } else {
                            perc = product?.storage_size?.carton_perc ?? 0;
                            length = product?.storage_size?.carton_length ?? 0;
                            width = product?.storage_size?.carton_width ?? 0;
                            height = product?.storage_size?.carton_height ?? 0;
                            document.getElementById('clen').innerHTML = "{{ translate('Carton Length') }}";
                            document.getElementById('cwid').innerHTML = "{{ translate('Carton Width') }}";
                            document.getElementById('chei').innerHTML = "{{ translate('Carton Height') }}";
                            document.getElementById('ccbm').innerHTML = "{{ translate('Carton CBM') }}";
                            document.getElementById('ctcbm').innerHTML = "{{ translate('Total Cartons CBM') }}";
                        }

                        const description = product?.storage_size?.description ?? '';
                        const note = product?.storage_size?.note ?? '';

                        const piece_cbm = ((length * width * height) / 1000000).toFixed(5);
                        const total_pieces_cbm = (piece_cbm * pro_qty).toFixed(3);
                        const storage_size = (parseFloat(total_pieces_cbm) + (parseFloat(total_pieces_cbm) * perc)).toFixed(3);
                        const occupied_cbm = Math.ceil(storage_size);
                        const rate = 10;
                        const gt = (occupied_cbm * rate).toFixed(3);

                        total += parseFloat(gt); // Add to total

                        tableRows += `
                            <tr>
                                <td>`+ i +`</td>
                                <td>${product.dirise_sku || ''}</td>
                                <td>${product.sku || ''}</td>
                                <td>${product.name || ''}</td>
                                <td>${description}</td>
                                <td>${pro_qty}</td>
                                <td>${product.low_stock_quantity || 0}</td>
                                <td>${product.unit_price || 0}</td>
                                <td>${product.weight || 0}</td>
                                <td>${length}</td>
                                <td>${width}</td>
                                <td>${height}</td>
                                <td>${piece_cbm}</td>
                                <td>${total_pieces_cbm}</td>
                                <td>${storage_size}</td>
                                <td>${occupied_cbm}</td>
                                <td>${rate}</td>
                                <td>KWD ${gt}</td>
                                <td>${note}</td>
                            </tr>`;
                        i++;
                    });

                    // Append the total row at the end
                    tableRows += `
                        <tr>
                            <td colspan="19" style="text-align:right;"><h5>Total: KWD ${total.toFixed(3)}</h5></td>
                        </tr>`;

                    // Replace the table body with the new rows
                    $('#productsTableBody').html(tableRows);

                    // Handle pagination links
                    if (response.products.links && response.products.links.length > 0) {
                        paginationLinks = response.products.links.map(link => {
                            if(link.url !== null) {
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link" href="${link.url}&seller_id=`+sellerId+`&start_date=`+startDate+`&end_date=`+endDate+`&transaction_date=`+transaction_date+`">${link.label}</a>
                                        </li>`;
                            } else {
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link disabled" href="javascript:void(0)" disabled>${link.label}</a>
                                        </li>`;
                            }
                        }).join('');

                        // Replace the pagination container with the new pagination links
                        $('.aiz-pagination .pagination').html(paginationLinks);
                    } else {
                        paginationLinks = '';
                        $('.aiz-pagination .pagination').html(paginationLinks);
                    }
                } else {
                    // If no data is found, display a message
                    $('#productsTableBody').html(`
                        <tr>
                            <td colspan="19" class="text-center">No data found.</td>
                        </tr>
                    `);

                    paginationLinks = '';
                    $('.aiz-pagination .pagination').html(paginationLinks);
                }

            },
            error: function(xhr, status, error) {
                alert('Error loading products details.');
            }
        });

    });

});
</script>

<script>
    function DownloadData() {

    // START GETTING DATA
    const startDate = $('#startDate').val();
    const endDate = $('#endDate').val();
    const transaction_date = $('#transaction_date').val();
    const sellerId = $("select[name='seller_id']").val();
    const report_type = $("select[name='report_type']").val();

    if (report_type == 'pieces') {
        var clen = 'Length';
        var cwid = 'Width';
        var chei = 'Height';
        var ccbm = 'Piece CBM';
        var ctcbm = 'Total Pieces CBM';
    }else{
        var clen = 'Carton Length';
        var cwid = 'Carton Width';
        var chei = 'Carton Height';
        var ccbm = 'Carton CBM';
        var ctcbm = 'Total Cartons CBM';
    }

    var excel = new ExcelJS.Workbook();
    var sheet = excel.addWorksheet('Data');

    // Define styles
    const headerStyle = {
        font: { bold: true, size: 16, color: { argb: 'ffffff' } },
        alignment: { vertical: 'middle', horizontal: 'center' },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: '305496' } }
    };

    const subHeaderStyle = {
        font: { bold: true, size: 12, color: { argb: '0a4a66' } },
        alignment: { vertical: 'middle', horizontal: 'center' },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'D8E0F3' } }
    };

    const bodyStyleEven = {
        font: { bold: true, size: 11, color: { argb: '0a4a66' } },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'D8E0F3' } },
        alignment: { vertical: 'middle', horizontal: 'center' }
    };

    const bodyStyleOdd = {
        font: { bold: true, size: 11, color: { argb: '0a4a66' } },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFB3C6E7' } },
        alignment: { vertical: 'middle', horizontal: 'center' }
    };

    const bodyStyleLogo = {
        font: { bold: true, size: 11, color: { argb: 'ffffff' } },
        alignment: { vertical: 'middle', horizontal: 'center' },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: '305496' } }
    };

    const bodyStyleYellow = {
        font: { bold: true, size: 11, color: { argb: '000000' } },
        fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'ffff00' } },
        alignment: { vertical: 'middle', horizontal: 'center' }
    };

    const bodyStyleAlignment = {
        font: { size: 11},
        alignment: { vertical: 'middle', horizontal: 'center' }
    };

    const borderStyle = {
        top: { style: 'thin' },
        left: { style: 'thin' },
        bottom: { style: 'thin' },
        right: { style: 'thin' }
    };

    // Add top header
    const topHeaderRow = sheet.addRow(['Inventory Report']);
    sheet.mergeCells(`A${topHeaderRow.number}:S${topHeaderRow.number}`);
    topHeaderRow.getCell(1).style = headerStyle;
    topHeaderRow.height = 50;

    // Add column headers
    const headerRow = sheet.addRow([
        'ID',
        'DIRISE SKU',
        'Client SKU',
        'Item Name',
        'Item Description',
        'Quantity',
        'Stock Alert',
        'Selling Price',
        'Weight',
        clen,
        cwid,
        chei,
        ccbm,
        ctcbm,
        'Storage Size',
        'Occupied CBM',
        'Rate',
        'Price',
        'Notes'
    ]);
    headerRow.eachCell(cell => {
        cell.style = subHeaderStyle;
        cell.border = borderStyle;
    });
    headerRow.height = 40;

    // Ajax Request to Get Data
    $.ajax({
        url: '{{ route("warehouse-stock.ReportsExcelData") }}',
        method: 'GET',
        data: {
            start_date: startDate,
            end_date: endDate,
            transaction_date: transaction_date,
            seller_id: sellerId
        },
        success: function(response) {

            if (response.products && response.products.length > 0) {

                // Iterate through the products data and build excel rows
                var i = 1;
                response.products.forEach(function(product) {

                    const pro_qty = product.calculated_qty !== null && product.calculated_qty !== undefined
                        ? product.calculated_qty
                        : (product.products_stocks ? product.products_stocks.qty : 0);

                    let perc, length, width, height;

                    if (report_type == 'pieces') {
                        perc = product?.storage_size?.perc ?? 0;
                        length = product?.storage_size?.length ?? 0;
                        width = product?.storage_size?.width ?? 0;
                        height = product?.storage_size?.height ?? 0;
                    } else {
                        perc = product?.storage_size?.carton_perc ?? 0;
                        length = product?.storage_size?.carton_length ?? 0;
                        width = product?.storage_size?.carton_width ?? 0;
                        height = product?.storage_size?.carton_height ?? 0;
                    }

                    const description = product?.storage_size?.description ?? '';
                    const note = product?.storage_size?.note ?? '';

                    // Populate the Excel file with data
                    const dataRow = sheet.addRow([
                        i,
                        product.dirise_sku || '',
                        product.sku || '',
                        product.name || '',
                        description,
                        pro_qty,
                        product.low_stock_quantity || 0,
                        product.unit_price || 0,
                        product.weight || 0,
                        length,
                        width,
                        height,
                        { formula: `J${i + 2} * K${i + 2} * L${i + 2} / 1000000` },
                        { formula: `M${i + 2} * F${i + 2}`},
                        { formula: `N${i + 2} + (N${i + 2} * ${perc})` },
                        { formula: `ROUNDUP( O${i + 2}, 0)` }, // Formula for another column
                        10,
                        { formula: `Q${i + 2} * P${i + 2}` },
                        note
                    ]);

                    // Apply body styles and borders
                    dataRow.eachCell(cell => {

                        if (i % 2 === 0) {
                            cell.style = {
                                font: bodyStyleEven.font,
                                fill: bodyStyleEven.fill,
                                alignment: bodyStyleEven.alignment
                            };
                        }else{
                            cell.style = {
                                font: bodyStyleOdd.font,
                                fill: bodyStyleOdd.fill,
                                alignment: bodyStyleOdd.alignment
                            };
                        }

                        cell.border = borderStyle;

                        // Apply specific number formats to specific cells
                        if (cell.col === 14) cell.numFmt = '0.000'; // Column N
                        if (cell.col === 15) cell.numFmt = '0.000'; // Column O
                        if (cell.col === 18) cell.numFmt = '[$KWD] #,##0.000'; // Column R
                    });

                    i++;

                });

                const addrow1 = sheet.addRow([
                    'Storage rate per CBM',
                    '',
                    '',
                    { formula: `Q${i + 2}` },
                    'Total pieces',
                    { formula: `SUM( F3:F${i + 1} )` },
                    'PFC',
                    'PFC',
                    { formula: `SUM( I3:I${i + 1} )` },
                    '',
                    '',
                    '',
                    '',
                    { formula: `SUM( N3:N${i + 1} )` },
                    { formula: `SUM( O3:O${i + 1} )` },
                    { formula: `SUM( P3:P${i + 1} )` },
                    { formula: `Q${i + 1} - (Q${i + 1} * O${i + 3})` },
                    { formula: `SUM( R3:R${i + 1} )` },
                    ''
                ]);

                // Apply body styles and borders to addrow1
                addrow1.eachCell(cell => {

                    if(cell.col > 4 && cell.col < 14 ){
                        cell.style = {
                            font: bodyStyleLogo.font,
                            fill: bodyStyleLogo.fill,
                            alignment: bodyStyleLogo.alignment
                        };
                    }else{
                        cell.style = {
                            font: bodyStyleYellow.font,
                            fill: bodyStyleYellow.fill,
                            alignment: bodyStyleYellow.alignment
                        };
                    }
                    cell.border = borderStyle;

                    // Apply specific number formats to specific cells
                    if (cell.col === 14) cell.numFmt = '0.000'; // Column N
                    if (cell.col === 15) cell.numFmt = '0.000'; // Column O
                    if (cell.col === 16) cell.numFmt = '0.0'; // Column P
                    if (cell.col === 18) cell.numFmt = '[$KWD] #,##0.000'; // Column R
                });

                const addrow2 = sheet.addRow([
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    'PFC',
                    'PFC',
                    '',
                    '',
                    '',
                    '',
                    '',
                    'Discount',
                    0.4,
                    'Discount Amount',
                    { formula: `R${i + 2} * O${i + 3}` },
                    'Grand Total',
                    { formula: `R${i + 2} - Q${i + 3}` }
                ]);

                // Apply body styles and borders to addrow2
                addrow2.eachCell(cell => {

                    if(cell.col > 4 && cell.col < 14 ){
                        cell.style = {
                            font: bodyStyleLogo.font,
                            fill: bodyStyleLogo.fill,
                            alignment: bodyStyleLogo.alignment
                        };
                    }else{
                        cell.style = {
                            font: bodyStyleYellow.font,
                            fill: bodyStyleYellow.fill,
                            alignment: bodyStyleYellow.alignment
                        };
                    }
                    cell.border = borderStyle;

                    // Apply specific number formats to specific cells
                    if (cell.col === 15) cell.numFmt = '0%'; // Column O
                    if (cell.col === 19) cell.numFmt = '[$KWD] #,##0.000'; // Column S
                });

                const addrow3 = sheet.addRow([
                    '',
                    '',
                    'PFC',
                    'Pending from client side',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    'Client Name',
                    response.seller_name
                ]);

                // Apply body styles and borders to addrow3
                addrow3.eachCell(cell => {
                    cell.style = bodyStyleAlignment;
                });

                const addrow4 = sheet.addRow([
                    '',
                    '',
                    'NDM',
                    'No Damage Found',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    'Signature',
                    '___________________________________'
                ]);

                // Apply body styles and borders to addrow4
                addrow4.eachCell(cell => {
                    cell.style = bodyStyleAlignment;
                });

                // Merge Specific Cells
                sheet.mergeCells(`A${i + 2}:C${i + 3}`);
                sheet.mergeCells(`D${i + 2}:D${i + 3}`);
                sheet.mergeCells(`E${i + 2}:E${i + 3}`);
                sheet.mergeCells(`F${i + 2}:F${i + 3}`);
                sheet.mergeCells(`J${i + 2}:M${i + 3}`);

                // Set column width
                sheet.columns.forEach(function(column) {
                    if(column.letter === 'A'){
                        column.width = 5;
                    }else if(column.letter === 'S'){
                        column.width = 40;
                    }else{
                        column.width = 20;
                    }
                });

                sheet.eachRow(function(row, rowNumber) {
                    row.height = 40;
                });

                // Download the Excel file
                excel.xlsx.writeBuffer().then(function(data) {
                    var blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                    var url = window.URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'Inventory-Report.xlsx';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                });

            }

        },
        error: function(xhr, status, error) {
            alert('Error Downloading Report!');
        }
    });
    // END GETTING DATA
}
</script>

@endsection
