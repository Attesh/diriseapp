@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class=" align-items-center">
        <h1 class="h3">{{translate('Dirise Storage Price Calculator')}}</h1>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <!--card body-->
            <div class="card-body">

                <div class="container mt-5">

                    <h3 class="text-center mb-5">{{translate('Storage Price Calculator')}}</h3>

                    <form id="price-calculator">
                        <!-- Dimensions Input -->
                        <div class="form-group row">
                            <label for="dimensions" class="col-md-3 col-form-label">{{translate('Enter Dimensions (cm)')}}:</label>
                            <div class="col-md-3">
                                <input type="number" id="length" class="form-control" placeholder="{{translate('Length')}}" min="1" value="1">
                            </div>
                            <div class="col-md-3">
                                <input type="number" id="width" class="form-control" placeholder="{{translate('Width')}}" min="1" value="1">
                            </div>
                            <div class="col-md-3">
                                <input type="number" id="height" class="form-control" placeholder="{{translate('Height')}}" min="1" value="1">
                            </div>
                        </div>

                        <!-- CBM Display -->
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">{{translate('Calculated CBM')}}:</label>
                            <div class="col-md-9">
                                <div id="cbm" class="form-control" readonly></div>
                            </div>
                        </div>

                        <!-- Base Monthly Bill -->
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">{{translate('Your Monthly Bill (KWD)')}}:</label>
                            <div class="col-md-9">
                                <div" id="monthly-bill" class="form-control" readonly></div>
                            </div>
                        </div>

                        <!-- Additional Options -->
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">{{translate('Do you need inventory check?')}}?</label>
                            <div class="col-md-9">
                                <select id="inventory-check" class="form-control">
                                    <option value="0">{{translate('No')}}</option>
                                    <option value="6">{{translate('Yes')}} (+{{translate('6 KWD per CBM')}})</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">{{translate('Do you need labeling')}}?</label>
                            <div class="col-md-4">
                                <select id="labeling-rate" class="form-control">
                                    <option value="0">{{translate('No')}}</option>
                                    <option value="0.012">0.012 {{translate('Fils')}}</option>
                                    <option value="0.015">0.015 {{translate('Fils')}}</option>
                                    <option value="0.017">0.017 {{translate('Fils')}}</option>
                                    <option value="0.020">0.020 {{translate('Fils')}}</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="number" id="number-of-labels" class="form-control" placeholder="{{translate('Number of Labels')}}" min="0">
                            </div>
                        </div>

                        <!-- Product Type -->
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">{{translate('Which type of product')}}?</label>
                            <div class="col-md-9">
                                <select id="product-type" class="form-control">
                                    <option value="available">{{translate('General Consumer (Available)')}}</option>
                                    <option value="waitlist">{{translate('Medicine (Waitlist)')}}</option>
                                    <option value="waitlist">{{translate('Food (Waitlist)')}}</option>
                                    <option value="waitlist">{{translate('Flammable (Waitlist)')}}</option>
                                    <option value="waitlist">{{translate('Chemicals (Waitlist)')}}</option>
                                    <option value="waitlist">{{translate('Dangerous (Waitlist)')}}</option>
                                </select>
                            </div>
                        </div>
                    </form>

                </div>

                <!-- Final Monthly Total -->
                <div class="container mt-5">
                    <div class="row d-flex justify-content-center">
                        <center>
                            <div class="col-12 bg-success rounded-2 fs-14 fw-700 shadow-success">
                                <p class="text-white p-2 px-3">{{translate('Total Monthly Bill (KWD)')}} <br> <span class="fs-20" id="total-bill"></span></p>
                            </div>
                        </center>
                    </div>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        const baseRate = 8; // 1 CBM = 8 KWD
                        const minCBM = 0.110;

                        // Helper function to calculate CBM
                        function calculateCBM() {
                            const length = parseFloat(document.getElementById('length').value) || 1;
                            const width = parseFloat(document.getElementById('width').value) || 1;
                            const height = parseFloat(document.getElementById('height').value) || 1;
                            return ((length * width * height) / 1e6).toFixed(2);
                        }

                        // Helper function to calculate total cost
                        function calculateTotal() {
                            const cbmRaw = parseFloat(calculateCBM());
                            const cbm = Math.max(minCBM, Math.ceil(cbmRaw * 1000) / 1000); // Apply rounding logic
                            const inventoryCheckRate = parseFloat(document.getElementById('inventory-check').value);
                            const labelingRate = parseFloat(document.getElementById('labeling-rate').value) || 0;
                            const numLabels = parseInt(document.getElementById('number-of-labels').value) || 0;

                            const baseBill = cbm * baseRate;
                            const inventoryCost = cbm * inventoryCheckRate;
                            const labelingCost = labelingRate * numLabels;

                            const totalBill = baseBill + inventoryCost + labelingCost;

                            document.getElementById('cbm').innerHTML = cbm.toFixed(2) + " m<sup>3</sup>";
                            document.getElementById('monthly-bill').innerHTML = baseBill.toFixed(0) + " KWD";
                            document.getElementById('total-bill').innerHTML = totalBill.toFixed(0) + ' KWD';
                        }

                        // Attach event listeners to all relevant inputs
                        const inputs = document.querySelectorAll('#length, #width, #height, #inventory-check, #labeling-rate, #number-of-labels');
                        inputs.forEach(input => input.addEventListener('input', calculateTotal));
                    });
                </script>

            </div>
        </div>
    </div>
</div>

@endsection
