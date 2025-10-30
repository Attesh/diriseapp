@extends('backend.layouts.app')

@section('content')
<div class="card">

    <form onsubmit="return false;" id="sort_orders" method="GET">
        <div class="card-header row gutters-5">

            <div class="col">
                <h5 class="mb-md-0 h6">{{ translate('Generate Invoice') }}</h5>
            </div>

            <div class="col-lg-2 my-2 ml-auto">
                <button class="btn btn-success" onclick="DownloadPDFInvoice()">PDF Invoice</button>
            </div>

            <div class="col-lg-2 my-2 ml-auto">
                <button class="btn btn-success" onclick="DownloadEXCELInvoice()">Excel Invoice</button>
            </div>

            <div class="col-lg-2 my-2 ml-auto">
                <select class="form-control aiz-selectpicker" name="seller_id" data-live-search="true">
                    <option value="">{{ translate('Select Seller') }}</option>

                    @foreach ($sellers as $key => $seller)
                    <option value="{{ $seller->id }}" {{ request('seller_id')==$seller->id ? 'selected' : '' }}>
                        {{ $seller->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            <div class="col-auto my-2">
                <div class="form-group mb-0">
                    <button type="submit" class="btn btn-primary" id="filterButton">{{ translate('Load') }}</button>
                </div>
            </div>

        </div>
    </form>

    <div class="container mt-4">
        <h4 class="mb-3">Invoice</h4>

        <!-- Invoice Info -->
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="row">
                    <!-- First Row: Date & Contract -->
                    <div class="col-md-6">
                        <label for="date">Date</label>
                        <div class="form-control text-truncate text-nowrap" id="date">12 March 2025</div>
                    </div>
                    <div class="col-md-6">
                        <label for="contract">Contract</label>
                        <input id="contract" class="form-control" value="" />
                    </div>
                </div>

                <div class="row mt-3">
                    <!-- Second Row: Time & Status -->
                    <div class="col-md-6">
                        <label for="time">Time</label>
                        <div class="form-control text-truncate text-nowrap" id="time">10:30 AM</div>
                    </div>
                    <div class="col-md-6">
                        <label for="status">Status</label>
                        <select id="status" class="form-control">
                            <option>Unpaid</option>
                            <option>Paid</option>
                        </select>
                    </div>
                </div>

                <!-- Rest of the Fields in a Single Column Layout -->
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="billto">Bill To</label>
                        <input id="billto" class="form-control" value="" />
                    </div>
                    <div class="col-md-6">
                        <label for="authSignatory">Authorized Signatory</label>
                        <input id="authSignatory" class="form-control" value="" />
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="authToSign">Authorized To Sign</label>
                        <input id="authToSign" class="form-control" value="" />
                    </div>
                    <div class="col-md-6">
                        <label for="authIssue">Authorized to Issue In/Out</label>
                        <input id="authIssue" class="form-control" value="" />
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <label for="address">Address</label>
                        <input id="address" class="form-control" value="" />
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="email">Email</label>
                        <input id="email" class="form-control" value="" />
                    </div>
                    <div class="col-md-6">
                        <label for="cellPhone">Cell Phone</label>
                        <input id="cellPhone" class="form-control" value="" />
                    </div>
                </div>

            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered" id="invoiceTable">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Delivery</th>
                        <th>Old Q</th>
                        <th>New Q</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Value</th>
                        <th>Unit</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="productRow">
                        <td><input type="text" class="form-control productName"></td>
                        <td><input type="text" class="form-control delivery"></td>
                        <td><input type="number" class="form-control oldQ"></td>
                        <td><input type="number" class="form-control newQ"></td>
                        <td><input type="number" class="form-control stock"></td>
                        <td><input type="number" class="form-control sold"></td>
                        <td><input type="number" class="form-control value"></td>
                        <td><input type="number" class="form-control unit"></td>
                        <td><input type="number" class="form-control total" readonly></td>
                        <td><button class="btn btn-danger removeRow">X</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button class="btn btn-primary" id="addRow">+ Add Row</button>

        <!-- Editable Fields and Summary -->
        <div class="mt-4">
            <div class="form-group">
                <label><strong>Sub Total:</strong></label>
                <input type="text" id="subTotal" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label><strong>Shipping Cost:</strong></label>
                <input type="number" id="shippingCost" class="form-control">
            </div>
            <div class="form-group">
                <label><strong>Coupon:</strong></label>
                <input type="number" id="coupon" class="form-control">
            </div>
            <div class="form-group">
                <label><strong>Total:</strong></label>
                <input type="text" id="total" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label><strong>Discount %:</strong></label>
                <input type="number" id="discount" class="form-control">
            </div>
            <div class="form-group">
                <label><strong>Discount Amount:</strong></label>
                <input type="text" id="discountAmount" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label><strong>Grand Total:</strong></label>
                <input type="text" id="grandTotal" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label><strong>Credit:</strong></label>
                <input type="number" id="credit" class="form-control">
            </div>
            <div class="form-group">
                <label><strong>Due Amount:</strong></label>
                <input type="text" id="dueAmount" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label><strong>Past Due:</strong></label>
                <input type="text" id="pastDue" class="form-control" readonly>
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

<script>
    $(document).ready(function () {
        // Set Current Date and Time
        $('#date').text(new Date().toLocaleDateString());
        $('#time').text(new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true }));

        // Function to calculate totals
        function calculateTotals() {
            let subTotal = 0;

            $(".productRow").each(function () {
                let value = parseFloat($(this).find(".value").val()) || 0;
                let unit = parseFloat($(this).find(".unit").val()) || 0;
                let total = value * unit;
                $(this).find(".total").val(total.toFixed(3));
                subTotal += total;
            });

            $("#subTotal").val(subTotal.toFixed(3));

            let shippingCost = parseFloat($("#shippingCost").val()) || 0;
            let coupon = parseFloat($("#coupon").val()) || 0;
            let total = subTotal + shippingCost - coupon;
            $("#total").val(total.toFixed(3));

            let discountPercent = parseFloat($("#discount").val()) || 0;
            let discountAmount = (total * discountPercent) / 100;
            let grandTotal = total - discountAmount;

            $("#discountAmount").val(discountAmount.toFixed(3));
            $("#grandTotal").val(grandTotal.toFixed(3));

            let credit = parseFloat($("#credit").val()) || 0;
            let dueAmount = grandTotal - credit;

            $("#dueAmount").val(dueAmount.toFixed(3));
            $("#pastDue").val(dueAmount.toFixed(3));
        }

        // Add Row
        $("#addRow").click(function () {
            let newRow = `
                <tr class="productRow">
                    <td><input type="text" class="form-control productName"></td>
                    <td><input type="text" class="form-control delivery"></td>
                    <td><input type="number" class="form-control oldQ"></td>
                    <td><input type="number" class="form-control newQ"></td>
                    <td><input type="number" class="form-control stock"></td>
                    <td><input type="number" class="form-control sold"></td>
                    <td><input type="number" class="form-control value"></td>
                    <td><input type="number" class="form-control unit"></td>
                    <td><input type="number" class="form-control total" readonly></td>
                    <td><button class="btn btn-danger removeRow">X</button></td>
                </tr>`;
            $("#invoiceTable tbody").append(newRow);
        });

        // Remove Row
        $(document).on("click", ".removeRow", function () {
            $(this).closest("tr").remove();
            calculateTotals();
        });

        // Auto-calculate on input change
        $(document).on("input", ".value, .unit, #discount, #credit, #shippingCost, #coupon", function () {
            calculateTotals();
        });

    });
</script>
<script>
    $('#filterButton').click(function() {

        const sellerId = $("select[name='seller_id']").val();

        // Send the data to the backend via AJAX when filter button is clicked
        $.ajax({
            url: '{{ route("filter-invoice") }}',
            method: 'POST',
            data: {
                seller_id: sellerId
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {

                let tableRows = '';
                let paginationLinks = '';

                if (response.seller) {
                    $('#billto').val(response.seller.name || '');
                    $('#address').val(response.seller.address || '');
                    $('#email').val(response.seller.email || '');
                    $('#cellPhone').val(response.seller.phone || '');
                }

            },
            error: function(xhr, status, error) {
                alert('Error loading seller information.');
            }
        });

    });
</script>

<script>
    function DownloadEXCELInvoice() {
        var excel = new ExcelJS.Workbook();
        var sheet = excel.addWorksheet('Invoice Data');

        // Define styles
        const headerStyle = {
            font: { bold: true, size: 13, color: { argb: '0a4a66' } },
            alignment: { vertical: 'middle', horizontal: 'center' },
            fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFB3C6E7' } }
        };

        const subHeaderStyle = {
            font: { bold: true, size: 11, color: { argb: '0a4a66' } },
            alignment: { vertical: 'middle', horizontal: 'center' },
            fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: 'D8E0F3' } }
        };

        const bodyStyle = {
            font: { size: 11, color: { argb: '0a4a66' } },
            alignment: { vertical: 'middle', horizontal: 'center' },
            border: {
                top: { style: 'thin' },
                left: { style: 'thin' },
                bottom: { style: 'thin' },
                right: { style: 'thin' }
            }
        };

        // Add top header
        const topHeaderRow = sheet.addRow(['Date:', $('#date').text(), '', 'Contract:', $('#contract').val()]);
        const timeRow = sheet.addRow(['Time:', $('#time').text(), '', 'Status:', $('#status').val()]);

        sheet.addRow([]);
        sheet.addRow(['Bill To:', $('#billto').val()]);
        sheet.addRow(['Authorized Signatory:', $('#authSignatory').val()]);
        sheet.addRow(['Authorized To Sign:', $('#authToSign').val()]);
        sheet.addRow(['Authorized to issue in/out:', $('#authIssue').val()]);
        sheet.addRow(['Address:', $('#address').val()]);
        sheet.addRow(['Email:', $('#email').val()]);
        sheet.addRow(['Cell Phone:', $('#cellPhone').val()]);

        sheet.addRow([]);

        // Add column headers
        const headerRow = sheet.addRow([
            'Product Name', 'Delivery', 'Piece', 'Old Q', 'New Q', 'Stock',
            'Sold', 'Value', 'Unit', 'Total'
        ]);
        headerRow.eachCell(cell => {
            cell.style = subHeaderStyle;
        });

        // Get table data dynamically
        $("#invoiceTable tbody tr").each(function () {
            let row = $(this);
            const dataRow = sheet.addRow([
                row.find(".productName").val() || '',
                row.find(".delivery").val() || '',
                row.find(".piece").val() || '',
                row.find(".oldQ").val() || '',
                row.find(".newQ").val() || '',
                row.find(".stock").val() || '',
                row.find(".sold").val() || '',
                row.find(".value").val() || '',
                row.find(".unit").val() || '',
                row.find(".total").val() || ''
            ]);

            dataRow.eachCell(cell => {
                cell.style = bodyStyle;
            });
        });

        // Add summary details
        sheet.addRow([]);
        sheet.addRow(['Sub Total:', $('#subTotal').val(), '', 'KWD']);
        sheet.addRow(['Shipping Cost:', $('#shippingCost').val(), '', 'KWD']);
        sheet.addRow(['Coupon:', $('#coupon').val(), '', 'KWD']);
        sheet.addRow(['Total:', $('#total').val(), '', 'KWD']);
        sheet.addRow(['Discount:', $('#discount').val(), '%']);
        sheet.addRow(['Discount Amount:', $('#discountAmount').val(), '', 'KWD']);
        sheet.addRow(['Grand Total:', $('#grandTotal').val(), '', 'KWD']);
        sheet.addRow(['Credit:', $('#credit').val(), '', 'KWD']);
        sheet.addRow(['Due Amount:', $('#dueAmount').val(), '', 'KWD']);
        sheet.addRow(['Past Due:', $('#pastDue').val(), '', 'KWD']);

        // Adjust column widths
        sheet.columns.forEach(column => {
            column.width = 20;
        });

        // Download the Excel file
        excel.xlsx.writeBuffer().then(function (data) {
            var blob = new Blob([data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
            var url = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'Invoice_Report.xlsx';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
        }).catch(function (error) {
            alert('Error generating the invoice file!');
            console.error(error);
        });
    }
</script>
<script>
function DownloadPDFInvoice() {
    // Create a new form element
    let form = document.createElement("form");
    form.method = "POST";
    form.action = "{{ route('download-invoice') }}";
    form.style.display = "none";

    // Add CSRF token
    let csrfInput = document.createElement("input");
    csrfInput.type = "hidden";
    csrfInput.name = "_token";
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    form.appendChild(csrfInput);

    // Collect all input fields
    let fields = [
        "contract", "status", "billto", "authSignatory", "authToSign", "authIssue",
        "address", "email", "cellPhone", "subTotal", "shippingCost", "coupon",
        "total", "discount", "discountAmount", "grandTotal", "credit", "dueAmount", "pastDue"
    ];

    fields.forEach(id => {
        let element = document.getElementById(id);
        if (element) {
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = id;
            input.value = element.value;
            form.appendChild(input);
        }
    });

    // Collect static text values (Date & Time)
    let staticFields = {
        "date": document.getElementById("date").innerText.trim(),
        "time": document.getElementById("time").innerText.trim()
    };

    for (const [name, value] of Object.entries(staticFields)) {
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = name;
        input.value = value;
        form.appendChild(input);
    }

    // Collect dynamic table data (Invoice Products)
    let productRows = document.querySelectorAll("#invoiceTable tbody .productRow");
    productRows.forEach((row, index) => {
        let rowData = {
            [`products[${index}][name]`]: row.querySelector(".productName").value,
            [`products[${index}][delivery]`]: row.querySelector(".delivery").value,
            [`products[${index}][oldQ]`]: row.querySelector(".oldQ").value,
            [`products[${index}][newQ]`]: row.querySelector(".newQ").value,
            [`products[${index}][stock]`]: row.querySelector(".stock").value,
            [`products[${index}][sold]`]: row.querySelector(".sold").value,
            [`products[${index}][value]`]: row.querySelector(".value").value,
            [`products[${index}][unit]`]: row.querySelector(".unit").value,
            [`products[${index}][total]`]: row.querySelector(".total").value
        };

        for (const [name, value] of Object.entries(rowData)) {
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = name;
            input.value = value;
            form.appendChild(input);
        }
    });

    // Append the form to the document body
    document.body.appendChild(form);

    // Submit the form
    form.submit();

    // Remove form after submission (optional)
    document.body.removeChild(form);
}

</script>
@endsection
