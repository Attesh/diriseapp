@extends('backend.layouts.app')

@section('content')

<section class="">
    <form class="" action="" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row gutters-5">
            <div class="col-md">
                <div class="row gutters-5 mb-3 d-flex justify-content-center">
                    <div class="col-md-3 mb-2 mb-md-0">
                        <div class="form-group mb-0">
                            <input class="form-control form-control-lg" type="text" name="barcode"
                                placeholder="{{ translate('Search by Barcode') }}"
                                onInput="filterProducts()">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <div class="form-group mb-0">
                            <input class="form-control form-control-lg" type="text" name="keyword"
                                placeholder="{{ translate('Search by Keyword') }}"
                                onInput="filterProducts()">
                        </div>
                    </div>
                    <div class="col-md-3 col-6 ">
                        <select name="seller_id" class="form-control form-control-lg aiz-selectpicker"
                            data-live-search="true" onchange="filterProducts()">
                            <option value="">{{ translate('All Vendors') }}</option>
                            @foreach ($sellers as $key => $seller)
                                <option value="{{ $seller->id }}">{{ $seller->name    }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-6 d-none">
                        <select name="poscategory" class="form-control form-control-lg aiz-selectpicker"
                            data-live-search="true" onchange="filterProducts()">
                            <option value="">{{ translate('All Categories') }}</option>
                            @foreach (\App\Models\Category::all() as $key => $category)
                                <option value="category-{{ $category->id }}">{{ $category->getTranslation('name') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-6  d-none">
                        <select name="brand" class="form-control form-control-lg aiz-selectpicker"
                            data-live-search="true" onchange="filterProducts()">
                            <option value="">{{ translate('All Brands') }}</option>
                            @foreach (\App\Models\Brand::all() as $key => $brand)
                                <option value="{{ $brand->id }}">{{ $brand->getTranslation('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="aiz-pos-product-list c-scrollbar-light">
                    <div class="d-flex flex-wrap justify-content-center" id="product-list">

                    </div>
                    <div id="load-more" class="text-center">
                        <div class="fs-14 d-inline-block fw-600 btn btn-soft-primary c-pointer"
                            onclick="loadMoreProduct()">{{ translate('Loading..') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

@endsection

@section('modal')
<!-- Modal Structure -->
<div id="productModal" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Stock</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="stockForm" method="POST" enctype="multipart/form-data">
                    <!-- Hidden input for product ID -->
                    <input type="hidden" id="productId" name="productId">
                    <input type="hidden" id="stockId" name="stock_id">

                    <div class="form-group">
                        <label>Stock: <b id="product_stock"></b></label>
                    </div>

                    <div class="form-group">
                        <label for="product_name">Product Name</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" required>
                    </div>

                    <div class="form-group">
                        <label for="product_dirise_sku">Dirise SKU</label>
                        <input type="text" class="form-control" id="product_dirise_sku" name="product_dirise_sku" required>
                    </div>

                    <div class="form-group">
                        <label for="product_sku">SKU</label>
                        <input type="text" class="form-control" id="product_sku" name="product_sku" required>
                    </div>

                    <div class="form-group">
                        <label for="product_barcode">Barcode</label>
                        <input type="text" class="form-control" id="product_barcode" name="product_barcode" required>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" required>
                    </div>

                    <div class="form-group">
                        <label for="thumbnail_img">
                            {{ translate('Thumbnail Image') }}
                            <small>(290x300)</small>
                        </label>
                        <div>
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">
                                        {{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" id="thumbnail_img" name="thumbnail_img" class="selected-files" required value="{{ old('thumbnail_img') }}">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="photos">
                            {{ translate('Gallery Images') }}
                        </label>
                        <div>
                            <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">
                                        {{ translate('Browse') }}</div>
                                </div>
                                <div class="form-control file-amount">{{ translate('Choose File') }}</div>
                                <input type="hidden" name="photos" id="photos" class="selected-files" value="{{ old('photos') }}">
                            </div>
                            <div class="file-preview box sm">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <textarea name="description" id="description" placeholder="Description" cols="60" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <!-- <label for="quantity">Note</label> -->
                        <textarea name="note" id="note" placeholder="Write a Note" cols="60" rows="2"></textarea>
                        <!-- <input type="number" class="form-control" id="quantity" name="quantity" required> -->
                    </div>
                    <div class="form-group">
                        <label>Action</label>
                        <div>
                            <input type="radio" id="increase" name="action" value="increase" required>
                            <label for="increase">Increase Stock <b>(+)</b></label>
                            <br>
                            <input type="radio" id="decrease" name="action" value="decrease" required>
                            <label for="decrease">Decrease Stock <b>(-)</b></label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="updateStock()">Submit</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection


@section('script')
<script type="text/javascript">

    var products = null;

    $(document).ready(function () {
        $('body').addClass('side-menu-closed');
        filterProducts();

        // Update label with file name when file is selected
        $("#ProductsImportInput").change(function () {
            var fileName = $(this).val().split("\\").pop();
            $(this).next(".custom-file-label").addClass("selected").html(fileName);
        });
    });

    function filterProducts() {
        var barcode = $('input[name=barcode]').val();
        var keyword = $('input[name=keyword]').val();
        var category = $('select[name=poscategory]').val();
        var brand = $('select[name=brand]').val();
        var seller_id = $('select[name=seller_id]').val();

        $.get('{{ route('pos.search_product') }}', { barcode: barcode, keyword: keyword, category: category, brand: brand, seller_id: seller_id }, function (data) {
            products = data;
            $('#product-list').html(null);
            setProductList(data);
        });
    }

    function loadMoreProduct() {
        var barcode = $('input[name=barcode]').val();
        var keyword = $('input[name=keyword]').val();
        var category = $('select[name=poscategory]').val();
        var brand = $('select[name=brand]').val();
        var seller_id = $('select[name=seller_id]').val();

        if (products != null && products.links.next != null) {
            $('#load-more').find('.btn').html('{{ translate('Loading..') }}');
            $.get(products.links.next, { barcode: barcode, keyword: keyword, category: category, brand: brand, seller_id: seller_id }, function (data) {
                products = data;
                setProductList(data);
            });
        }
    }

    $('.product-card').on('click', function () {
        const productId = $(this).data('product-id');
        const stockId = $(this).data('stock-id');
        const pname = $(this).data('product-name');
        const pdirisesku = $(this).data('product-dirise-sku');
        const psku = $(this).data('product-sku');
        const pbarcode = $(this).data('product-barcode');
        const pstock = $(this).data('product-stock');
        $('#productId').val(productId);  // Set product ID in the hidden input
        $('#stockId').val(stockId); // Set stock id in hidden input
        $('#product_name').val(pname);  // Set product name in modal
        $('#product_dirise_sku').val(pdirisesku);  // Set product dirise sku in model
        $('#product_sku').val(psku);  // Set product sku in model
        $('#product_barcode').val(pbarcode);  // Set product barcode in model
        $('#product_stock').html(pstock);  // Set product stock in model
        $('#productModal').modal('show');  // Show the modal
    });

    function setProductList(data) {
        for (var i = 0; i < data.data.length; i++) {

            let productHTML = `<div class="w-140px w-xl-180px w-xxl-210px mx-2 product-card"
                data-product-name="${data.data[i].name}"
                data-product-dirise-sku="${data.data[i].dirise_sku}"
                data-product-sku="${data.data[i].sku}"
                data-product-barcode="${data.data[i].barcode}"
                data-product-stock="${data.data[i].qty}"
                data-product-id="${data.data[i].id}"
                data-stock-id="${data.data[i].stock_id}
            ">
            <div class="card bg-white product-card">
                <div class="position-relative">
                    ${data.data[i].digital == 0
                        ?
                            `<span class="absolute-top-left mt-1 ml-1 mr-0">
                                ${data.data[i].qty > 0
                                    ? `<span class="badge badge-inline badge-success fs-13">{{ translate('In stock') }}`
                                    : `<span class="badge badge-inline badge-danger fs-13">{{ translate('Out of stock') }}` }
                                : ${data.data[i].qty}</span>
                            </span>`
                        : ''
                    }
                    ${data.data[i].variant != null
                        ? `<span class="badge badge-inline badge-warning absolute-bottom-left mb-1 ml-1 mr-0 fs-13 text-truncate">${data.data[i].variant}</span>`
                        : '' }
                    <img src="${data.data[i].thumbnail_image }" class="card-img-top img-fit h-120px h-xl-180px h-xxl-210px mw-100 mx-auto"
                    onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                </div>
                <div class="card-body p-2 p-xl-3">
                    <div class="text-truncate fw-600 fs-14 mb-2">${data.data[i].name}</div>
                    <div class="">
                        ${data.data[i].price != data.data[i].base_price
                            ? `<del class="mr-2 ml-0">${data.data[i].base_price}</del><span>${data.data[i].price}</span>`
                            : `<span>${data.data[i].base_price}</span>`
                        }
                    </div>
                </div>

            </div>
        </div>`;

            // Append product HTML
            $('#product-list').append(productHTML);
        }

        // Event listener for opening modal on product click
        $('.product-card').on('click', function () {
            const productId = $(this).data('product-id');
            const stockId = $(this).data('stock-id');
            const pname = $(this).data('product-name');
            const pdirisesku = $(this).data('product-dirise-sku');
            const psku = $(this).data('product-sku');
            const pbarcode = $(this).data('product-barcode');
            const pstock = $(this).data('product-stock');
            $('#productId').val(productId);  // Set product ID in the hidden input
            $('#stockId').val(stockId); // Set stock id in hidden input
            $('#product_name').val(pname);  // Set product name in modal
            $('#product_dirise_sku').val(pdirisesku);  // Set product dirise sku in model
            $('#product_sku').val(psku);  // Set product sku in model
            $('#product_barcode').val(pbarcode);  // Set product barcode in model
            $('#product_stock').html(pstock);  // Set product stock in model
            $('#productModal').modal('show');  // Show the modal
        });

        if (data.links.next != null) {
            $('#load-more').find('.btn').html('{{ translate('Load More.') }}');
        }
        else {
            $('#load-more').find('.btn').html('{{ translate('Nothing more found.') }}');
        }
    }

    function updateStock() {

        const productId = $('#productId').val();
        const stockId = $('#stockId').val();
        const product_name = $('#product_name').val();
        const product_dirise_sku = $('#product_dirise_sku').val();
        const product_sku = $('#product_sku').val();
        const product_barcode = $('#product_barcode').val();
        const thumbnail_img = $('#thumbnail_img').val();
        const photos = $('#photos').val();
        const quantity = $('#quantity').val();
        const note = $('#note').val();
        const description = $('#description').val();
        const action = $('input[name="action"]:checked').val();

        // Send the data via AJAX or handle it as needed
        $.ajax({
            url: "{{route('pos.updateStock')}}",
            method: 'POST',
            data: {
                _token: AIZ.data.csrf,
                productId: productId,
                stockId: stockId,
                product_name : product_name,
                product_dirise_sku : product_dirise_sku,
                product_sku : product_sku,
                product_barcode : product_barcode,
                thumbnail_img: thumbnail_img,
                photos: photos,
                quantity: quantity,
                description: description,
                note: note,
                action: action
            },
            success: function (data) {

                if(data.success == true){
                    AIZ.plugins.notify('success', data.message);
                    $('#productModal').modal('hide');  // Close the modal

                    // Reload the page after successful update
                    location.reload();
                }else{
                    AIZ.plugins.notify('danger', data.message);
                }
            },
            error: function (error) {
                AIZ.plugins.notify('danger', 'Failed to update stock. Please refresh and retry!');
            }
        });
    }

</script>
@endsection
