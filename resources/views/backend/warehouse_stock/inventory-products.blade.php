@extends('backend.layouts.app')

@section('content')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class=" align-items-center">
        <h1 class="h1 mt-3">{{translate('Update Inventory Products')}}</h1>
    </div>
</div>

<style>
.fixed-button {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    z-index: 100000;
    background: white;
    padding: 10px;
    box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.2);
}
</style>

<div class="row">
    <div class="col-md-12 mx-auto">
        <div class="card">
            <div class="card-body">
                <form id="filterForm" action="{{ route('warehouse-stock.inventory-products') }}" method="GET">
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

                <div class="table-responsive mb-3">
                    <table class="table table-bordered y mb-0">
                        <thead id="transactionsTable">
                            <tr>
                                <th>{{ translate('ID') }}</th>
                                <th>{{ translate('Item Name') }}</th>
                                <th>{{ translate('Dirise SKU') }}</th>
                                <th>{{ translate('SKU') }}</th>
                                <th>{{ translate('Barcode') }}</th>
                                <th>{{ translate('Unit Price') }}</th>
                                <th>{{ translate('Product Stock') }}</th>
                                <th>{{ translate('Category') }}</th>
                                <th>{{ translate('Brand') }}</th>
                                <th>{{ translate('Unit') }}</th>
                                <th>{{ translate('Weight') }}</th>
                                <th>{{ translate('Minimum Purchase Qty') }}</th>
                                <th>{{ translate('Low Stock Qty') }}</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            @php
                                $i = request('page') ? (request('page')*200)-199 : 1;
                            @endphp
                            @forelse ($products as $product)
                                <tr data-product-id="{{ $product->id }}">

                                    <td>{{ $i }}</td>

                                    {{-- Name --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Name</div>

                                        <input type='text' class="name-input" data-product-id="{{ $product->id }}" value='{{ $product->getTranslation('name') }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Dirise SKU --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Dirise SKU</div>

                                        <input type='text' class="dirise_sku-input" data-product-id="{{ $product->id }}" value='{{ $product->dirise_sku ?? '' }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- SKU --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">SKU</div>

                                        <input type='text' class="sku-input" data-product-id="{{ $product->id }}" value='{{ $product->sku ?? '' }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Barcode --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Barcode</div>

                                        <input type='text' class="barcode-input" data-product-id="{{ $product->id }}" value='{{ $product->barcode ?? '' }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Unit Price --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Unit Price</div>

                                        <input type='number' step="0.000" class="unit_price-input" data-product-id="{{ $product->id }}" value='{{ $product->unit_price }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Product Stock --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Product Stock</div>

                                        @if($product->variant_product === 1)
                                            <table class="table table-bordered" title="{{ $product->getTranslation('name') }}">
                                                <thead>
                                                    <th>Variant</th>
                                                    <th>Stock</th>
                                                </thead>
                                                @foreach ($product->stocks as $stock)
                                                    <tr>
                                                        <td>{{ $stock->variant }}</td>
                                                        <td>
                                                            <input type='number' min="1" step="1" class="product_stock-input" data-product-id="{{ $product->id }}" data-stock-id="{{ $stock->id }}" value='{{ $stock->qty }}' />
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </table>
                                        @else
                                            <input type='number' min="1" step="1" class="product_stock-input" data-product-id="{{ $product->id }}" data-stock-id="{{ $product->stocks[0]->id ?? 0 }}" value='{{ $product->stocks[0]->qty ?? 0 }}' title="{{ $product->getTranslation('name') }}" />
                                        @endif
                                    </td>

                                    {{-- Categories --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Categories</div>

                                        <select class="category-input form-control forselect aiz-selectpicker" name="category_id" data-product-id="{{ $product->id }}" data-live-search="true" title="{{ $product->getTranslation('name') }}">
                                            <option value="">{{ translate('Select Category') }}</option>
                                            @foreach ($categories as $category)
                                                <!-- Main Category Option - Bold -->
                                                <option value="{{ $category->id }}" style="font-weight: bold;"
                                                    @if(($category->id ?? 1) == ($product->category?->category_id ?? 1)) selected @endif>
                                                    {{ $category->getTranslation('name') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    {{-- Brands --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Brands</div>

                                        <select class="brand-input form-control aiz-selectpicker" name="brand_id" id="brand_id" data-live-search="true" data-product-id="{{ $product->id }}" title="{{ $product->getTranslation('name') }}">
                                            <option value="">{{ translate('Select Brand') }}</option>
                                            @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}" @if($product->brand_id == $brand->id) selected @endif>{{ $brand->getTranslation('name') }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    {{-- Unit --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Unit</div>

                                        <input type='text' class="unit-input" data-product-id="{{ $product->id }}" value='{{ $product->getTranslation('unit') }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Weight --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Weight</div>

                                        <input type='number' step="0.01" min='0' class="weight-input" data-product-id="{{ $product->id }}" value='{{ $product->weight }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Minimum Purchase Quantity --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Minimum Purchase Qty</div>

                                        <input type='number' min="1" class="min_qty-input" data-product-id="{{ $product->id }}" value='@if($product->min_qty <= 1){{ 1 }}@else{{ $product->min_qty }}@endif' title="{{ $product->getTranslation('name') }}" />
                                    </td>

                                    {{-- Low Stock Qty --}}
                                    <td>
                                        <div class="mb-2 fw-700" title="{{ $product->getTranslation('name') }}">Low Stock Qty</div>

                                        <input type='number' step='1' min="0" class="low_stock_quantity-input" data-product-id="{{ $product->id }}" value='{{ $product->low_stock_quantity }}' title="{{ $product->getTranslation('name') }}" />
                                    </td>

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

                    <div class="aiz-pagination mt-4">
                        <ul class="pagination">
                            {{ $products->appends(request()->input())->links() }}
                        </ul>
                    </div>

                </div>
                
                <div class="p-3 mt-15">
                    <button type="button" id="updateAllButton" class="btn btn-success">
                        {{ translate('Update All') }}
                    </button>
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

    $(document).ready(function () {
        $('.forselect .aiz-selectpicker').each(function () {
            $(this).parent().find('.dropdown-toggle').css('width', '200px');
        });
    });

    // Filter button click event
    $('#filterButton').click(function() {

        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        const sellerId = $("select[name='seller_id']").val();

        // Send the data to the backend via AJAX when the filter button is clicked
        $.ajax({
            url: '{{ route("warehouse-stock.InventoryProducts") }}',
            method: 'POST',
            data: {
                start_date: startDate,
                end_date: endDate,
                seller_id: sellerId,
                filter: true,
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                let tableRows = '';
                let paginationLinks = '';

                if (response.products.data && response.products.data.length > 0) {
                    var i = 1;
                    response.products.data.forEach(function(product) {
                        tableRows += `
                            <tr data-product-id="${product.id}">
                                <td>${i}</td>

                                <td><input type='text' class="name-input" data-product-id="${product.id}" value="${product.name || ''}" /></td>
                                <td><input type='text' class="dirise_sku-input" data-product-id="${product.id}" value="${product.dirise_sku || ''}" /></td>
                                <td><input type='text' class="sku-input" data-product-id="${product.id}" value="${product.sku || ''}" /></td>
                                <td><input type='text' class="barcode-input" data-product-id="${product.id}" value="${product.barcode || ''}" /></td>
                                <td><input type='number' step="0.000" class="unit_price-input" data-product-id="${product.id}" value="${product.unit_price || 0}" /></td>

                                <td>
                                    ${product.variant_product === 1 ? `
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Variant</th>
                                                    <th>Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${product.stocks.map(stock => `
                                                    <tr>
                                                        <td>${stock.variant}</td>
                                                        <td>
                                                            <input type='number' min="1" step="1" class="product_stock-input" data-product-id="${product.id}" data-stock-id="${stock.id}" value="${stock.qty || 0}" />
                                                        </td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    ` : `
                                        <input type='number' min="1" step="1" class="product_stock-input" data-product-id="${product.id}" data-stock-id="${product.stocks[0]?.id || ''}" value="${product.stocks[0]?.qty || 0}" />
                                    `}
                                </td>

                                <td>
                                    <select class="category-input form-control aiz-selectpicker" name="category_id" data-product-id="${product.id}" data-live-search="true">
                                        <option value="">Select Category</option>
                                        ${response.categories.map(category => `
                                            <option value="${category.id}" ${category.id == product?.category?.category_id ?? 1 ? 'selected' : ''}>
                                                ${category.name}
                                            </option>
                                        `).join('')}
                                    </select>
                                </td>

                                <td>
                                    <select class="brand-input form-control aiz-selectpicker" name="brand_id" data-product-id="${product.id}" data-live-search="true">
                                        <option value="">Select Brand</option>
                                        ${response.brands.map(brand => `
                                            <option value="${brand.id}" ${brand.id == product.brand_id ? 'selected' : ''}>
                                                ${brand.name}
                                            </option>
                                        `).join('')}
                                    </select>
                                </td>

                                <td><input type='text' class="unit-input" data-product-id="${product.id}" value="${product.unit || ''}" /></td>
                                <td><input type='number' step="0.01" min='0' class="weight-input" data-product-id="${product.id}" value="${product.weight || 0}" /></td>
                                <td><input type='number' min="1" class="min_qty-input" data-product-id="${product.id}" value="${product.min_qty > 1 ? product.min_qty : 1}" /></td>
                                <td><input type='number' step='1' min="0" class="low_stock_quantity-input" data-product-id="${product.id}" value="${product.low_stock_quantity || 0}" /></td>
                            </tr>`;
                        i++;
                    });

                    // Replace the table body with the new rows
                    $('#productsTableBody').html(tableRows);

                    // Reinitialize AIZ Select Picker
                    $('.forselect .aiz-selectpicker').selectpicker('refresh');

                    $(document).ready(function () {
                        $('.forselect .aiz-selectpicker').each(function () {
                            $(this).parent().find('.dropdown-toggle').css('width', '200px');
                        });
                    });

                    // Handle pagination links
                    if (response.products.links && response.products.links.length > 0) {
                        paginationLinks = response.products.links.map(link => {
                            if (link.url !== null) {
                                return `<li class="page-item ${link.active ? 'active' : ''}">
                                            <a class="page-link" href="${link.url}&seller_id=${sellerId}&start_date=${startDate}&end_date=${endDate}">${link.label}</a>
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
                            <td colspan="13" class="text-center">No data found.</td>
                        </tr>
                    `);
                    $('.aiz-pagination .pagination').html('');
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
            let productData = {
                product_id: productId,
                name: $(this).find('.name-input').val(),
                dirise_sku: $(this).find('.dirise_sku-input').val(),
                sku: $(this).find('.sku-input').val(),
                barcode: $(this).find('.barcode-input').val(),
                unit_price: $(this).find('.unit_price-input').val(),

                category_id: $(this).find('.category-input').selectpicker('val') || $(this).find('.category-input').val(),
                brand_id: $(this).find('.brand-input').selectpicker('val') || $(this).find('.brand-input').val(),

                unit: $(this).find('.unit-input').val(),
                weight: $(this).find('.weight-input').val(),
                min_qty: $(this).find('.min_qty-input').val(),
                low_stock_quantity: $(this).find('.low_stock_quantity-input').val(),
                stocks: []
            };

            // Collect variant stock data if applicable
            $(this).find('.product_stock-input').each(function () {
                let stockId = $(this).data('stock-id');
                let stockQty = $(this).val();

                if (stockId) {
                    productData.stocks.push({
                        stock_id: stockId,
                        qty: stockQty
                    });
                }
            });

            data.push(productData);
        }
    });

    // Send the data to the backend
    $.ajax({
        url: '{{ route("warehouse-stock.update-inventory-products") }}',
        method: 'POST',
        data: {
            products: data,
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        success: function (response) {
            AIZ.plugins.notify('success', 'Inventory products updated successfully!');
        },
        error: function (xhr, status, error) {
            AIZ.plugins.notify('danger', 'Error updating products.');
        },
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const updateButtonDiv = document.querySelector(".p-3"); // Button container
    const cardBody = document.querySelector(".card-body"); // Main container
    const parentCard = document.querySelector(".card"); // Parent container

    function updateButtonPosition() {
        let cardRect = parentCard.getBoundingClientRect();
        let buttonHeight = updateButtonDiv.offsetHeight;

        if (cardRect.bottom <= window.innerHeight) {
            updateButtonDiv.classList.remove("fixed-button");
            updateButtonDiv.classList.add("sticky-button-container");
        } else {
            updateButtonDiv.classList.add("fixed-button");
            updateButtonDiv.classList.remove("sticky-button-container");
            updateButtonDiv.style.left = cardRect.left + "px";
            updateButtonDiv.style.width = cardRect.width + "px";
        }
    }

    window.addEventListener("scroll", updateButtonPosition);
    window.addEventListener("resize", updateButtonPosition);
    updateButtonPosition();
});
</script>
@endsection
