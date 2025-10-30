@extends('backend.layouts.app')

@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class=" align-items-center">
        <h1 class="h1 mt-3">{{translate('Update Storage Size of Warehouse Products')}}</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
            <div class="card-body">
                <form id="filterForm" action="{{ route('warehouse-stock.inventory-reports') }}" method="GET">
                    <div class="form-group row offset-lg-2">

                        <div class="col-md-10 mt-2">
                            <select name="seller_id" class="form-control form-control-lg aiz-selectpicker"
                                data-live-search="true">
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
                        <div class="col-md-2">
                                <button type="button" class="btn btn-primary" id="filterButton">{{ translate('Filter') }}</button>
                            </div>
                        </div>
                    </div>

                </form>

                <div class="p-3 mt-5">
                    <button type="button" id="updateAllButton" class="btn btn-success">{{ translate('Update All') }}</button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered y mb-0">
                        <thead id="transactionsTable">
                            <tr>
                                <th>{{ translate('ID') }}</th>
                                <th>{{ translate('DIRISE SKU') }}</th>
                                <th>{{ translate('Item Name') }}</th>
                                <th>{{ translate('Pieces Percentage') }}</th>
                                <th>{{ translate('Pieces Length') }}</th>
                                <th>{{ translate('Pieces Width') }}</th>
                                <th>{{ translate('Pieces Height') }}</th>
                                <th>{{ translate('Carton Percentage') }}</th>
                                <th>{{ translate('Carton Length') }}</th>
                                <th>{{ translate('Carton Width') }}</th>
                                <th>{{ translate('Carton Height') }}</th>
                                <th>{{ translate('Description') }}</th>
                                <th>{{ translate('Note') }}</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            @php
                                $i = request('page') ? (request('page')*50)-49 : 1;
                            @endphp
                            @forelse ($products as $product)
                                <tr data-product-id="{{ $product->id }}">
                                    <td>{{ $i }}</td>
                                    <td>{{ $product->dirise_sku }}</td>
                                    <td>{{ $product->name }}</td>

                                    {{-- For Pieces --}}
                                    <td><input type='number' class="perc-input" step="0.01" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->perc ?? 0 }}' /></td>
                                    <td><input type='number' class="length-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->length ?? 0 }}' /></td>
                                    <td><input type='number' class="width-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->width ?? 0 }}' /></td>
                                    <td><input type='number' class="height-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->height ?? 0 }}' /></td>

                                    {{-- For Cartons --}}
                                    <td><input type='number' class="carton_perc-input" step="0.01" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->carton_perc ?? 0 }}' /></td>
                                    <td><input type='number' class="carton_length-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->carton_length ?? 0 }}' /></td>
                                    <td><input type='number' class="carton_width-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->carton_width ?? 0 }}' /></td>
                                    <td><input type='number' class="carton_height-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->carton_height ?? 0 }}' /></td>

                                    <td><input type='text' class="description-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->description ?? '' }}' /></td>
                                    <td><input type='text' class="note-input" data-product-id="{{ $product->id }}" value='{{ $product->storage_size->note ?? '' }}' /></td>
                                </tr>
                                @php
                                    $i++;
                                @endphp
                            @empty
                                <tr>
                                    <td colspan="19" class="text-center">No Data Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="aiz-pagination mt-4">
                    <ul class="pagination">
                        {{ $products->appends(request()->input())->links() }}
                    </ul>
                </div>

                <div class="p-3 mt-5">
                    <button type="button" id="updateAllButton" class="btn btn-success">{{ translate('Update All') }}</button>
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

    // Filter button click event
    $('#filterButton').click(function() {

        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        const sellerId = $("select[name='seller_id']").val();

        // Send the data to the backend via AJAX when filter button is clicked
        $.ajax({
            url: '{{ route("warehouse-stock.filterStorageSizeProducts") }}',
            method: 'POST',
            data: {
                start_date: startDate,
                end_date: endDate,
                seller_id: sellerId
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {

                let tableRows = '';
                let paginationLinks = '';

                if (response.products.data && response.products.data.length > 0) {

                    // Iterate through the products data and build rows
                    var i = 1;
                    response.products.data.forEach(function(product) {

                        const perc = product?.storage_size?.perc ?? 0;
                        const length = product?.storage_size?.length ?? 0;
                        const width = product?.storage_size?.width ?? 0;
                        const height = product?.storage_size?.height ?? 0;

                        const carton_perc = product?.storage_size?.carton_perc ?? 0;
                        const carton_length = product?.storage_size?.carton_length ?? 0;
                        const carton_width = product?.storage_size?.carton_width ?? 0;
                        const carton_height = product?.storage_size?.carton_height ?? 0;

                        const description = product?.storage_size?.description ?? '';
                        const note = product?.storage_size?.note ?? '';

                        tableRows += `
                            <tr data-product-id="${product.id}">
                                <td>`+ i +`</td>
                                <td>${product.dirise_sku || ''}</td>
                                <td>${product.name || ''}</td>

                                <td><input type="number" class="perc-input" step="0.01" data-product-id="${product.id}" value="${perc || 0}" /></td>
                                <td><input type="number" class="length-input" data-product-id="${product.id}" value="${length || 0}" /></td>
                                <td><input type="number" class="width-input" data-product-id="${product.id}" value="${width || 0}" /></td>
                                <td><input type="number" class="height-input" data-product-id="${product.id}" value="${height || 0}" /></td>

                                <td><input type="number" class="carton_perc-input" step="0.01" data-product-id="${product.id}" value="${carton_perc || 0}" /></td>
                                <td><input type="number" class="carton_length-input" data-product-id="${product.id}" value="${carton_length || 0}" /></td>
                                <td><input type="number" class="carton_width-input" data-product-id="${product.id}" value="${carton_width || 0}" /></td>
                                <td><input type="number" class="carton_height-input" data-product-id="${product.id}" value="${carton_height || 0}" /></td>

                                <td><input type="text" class="description-input" data-product-id="${product.id}" value="${description || ''}" /></td>
                                <td><input type="text" class="note-input" data-product-id="${product.id}" value="${note || ''}" /></td>
                            </tr>`;
                            i++;
                    });

                    // Replace the table body with the new rows
                    $('#productsTableBody').html(tableRows);

                    // Handle pagination links
                    if (response.products.links && response.products.links.length > 0) {
                        paginationLinks = response.products.links.map(link => {
                            if(link.url !== null)
                            {
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link" href="${link.url}&seller_id=`+sellerId+`&start_date=`+startDate+`&end_date=`+endDate+`">${link.label}</a>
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
                alert('Error loading products.');
            }
        });

    });

});
</script>

<script>
$(document).on('click', '#updateAllButton', function () {
    let data = [];

    // Iterate over each row
    $('#productsTableBody tr').each(function () {
        let productId = $(this).data('product-id');
        if (productId) {
            data.push({
                product_id: productId,

                perc: $(this).find('.perc-input').val(),
                length: $(this).find('.length-input').val(),
                width: $(this).find('.width-input').val(),
                height: $(this).find('.height-input').val(),

                carton_perc: $(this).find('.carton_perc-input').val(),
                carton_length: $(this).find('.carton_length-input').val(),
                carton_width: $(this).find('.carton_width-input').val(),
                carton_height: $(this).find('.carton_height-input').val(),

                description: $(this).find('.description-input').val(),
                note: $(this).find('.note-input').val(),
            });
        }
    });

    // Send the data to the backend
    $.ajax({
        url: '{{ route("warehouse-stock.update-storage-size") }}',
        method: 'POST',
        data: {
            products: data,
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        success: function (response) {
            AIZ.plugins.notify('success', 'Products updated successfully!');
        },
        error: function (xhr, status, error) {
            AIZ.plugins.notify('danger', 'Error updating products.');
        },
    });
});
</script>

@endsection
