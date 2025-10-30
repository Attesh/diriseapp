@extends('layouts.vertical-menu.master')
@section('css')
<style>
.input-container {
    padding-bottom: 1em;
}

.left-inner-addon {
    position: relative;
}

.left-inner-addon input {
    padding-left: 35px !important;
}

.left-inner-addon i {
    position: absolute;
    padding: 12px 12px;
    pointer-events: none;
}

strong.select2-results__group {
    font-size: 33px;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.modal-dialog {
    max-width: 100%;
    margin: 1rem;
}

.img-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 500px;
    background-color: #f7f7f7;
    overflow: hidden;
}

.modal-dialog {
    max-width: 100%;
    margin: 1rem;
}

.img-containers {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 500px;
    background-color: #f7f7f7;
    overflow: hidden;
}
</style>
{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"> --}}

<link rel="stylesheet" type="text/css"
    href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/ion.rangeSlider/css/ion.rangeSlider.skinSimple.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/date-picker/spectrum.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/multipleselect/multiple-select.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/select2/select2.min.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.css')}}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
<link href="{{ URL::asset('assets/plugins/wysiwyag/richtext.css')}}" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha384-GLhlTQ8i04FZRIq3z9tDBL6L2L5Uq7Jwsdaxt02n2bp5FaS98PZQfa/in4N7Jg6e" crossorigin="anonymous">



@endsection
@section('page-header')
<!-- PAGE-HEADER -->
<div>
    <h1 class="page-title">{{$title}}</h1>
</div>
<!-- PAGE-HEADER END -->
@endsection
@section('content')
<div class="card">
    <div class="card-body" id="add_space">
        <form action="{{ route('dashboard.vendorsettings.store') }}" method="post" enctype="multipart/form-data">
            <input type="hidden" value="1" name="form_no">
            <input type="hidden" value="{{$vender_id}}" name="vendor_id">
            @csrf
            <h3 class="mt-5">Optional Fields</h3>
            <hr>

            <div class="row">
                <div class="col-md-6">
                    <!-- <form action="{{ route('upload-image') }}" method="POST" enctype="multipart/form-data"> -->
                        @csrf
                        <div class="form-group">
                            <label> Store Logo </label><br>
                            <input type="file" name="store_logo" id="store_logo" value="{{Auth::user()->store_logo}}"
                                accept="image/*">
                        </div>
                    <!-- </form> -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <img class="vendor_image" id="croppedImage"
                                {{-- src="{{url('/images/vendor/settings/'.Auth::user()->store_logo)}}" --}}
                                src="{{url('vendor-shop/'.Auth::user()->store_logo)}}"
                                style="height:100px;width:100px;" alt="Cropped image">
                        </div>
                        <div>
                            <!-- <button type="submit" id="cropButton">Upload</button> -->
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- <form action="{{ route('uploads-image') }}" method="POST" enctype="multipart/form-data"> -->
                        @csrf
                        <div class="form-group">
                            <label>Store Banner </label><br>
                            <input type="file" name="banner_profile" id="banner_profile"
                                value="{{Auth::user()->banner_profile}}" accept="image/*">
                        </div>
                    <!-- </form> -->

                    <div class="col-md-4">
                        <div class="form-group">
                            <img class="vendor_image" id="croppedImages"
                                {{-- src="{{url('/images/vendor/settings/'.Auth::user()->banner_profile)}}" --}}
                                src="{{url('vendor-shop/'.Auth::user()->banner_profile)}}"
                                style="height:100px;width:100px;" alt="Cropped image">
                        </div>
                        <div>
                            <!-- <button type="submit" id="cropButtons">Upload</button> -->
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label"> Store Banner Description</label>
                        <textarea class="form-control" id="exampleInputuname_1"
                            name="store_banner_desccription">{{isset($data['store_banner_desccription']) ? $data['store_banner_desccription'] : '' }}</textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label ">Store url </label>
                        <input type="text" name="store_url" class="form-control " value="{{Auth::user()->store_url??''}}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Tax Number</label>
                        <input type="text" class="form-control" name="tax_number" value="{{$vendor_profile->tax_number ??''}}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Work Email</label>
                        <input type="email" class="form-control" name="work_email" value="{{$vendor_profile->work_email ??''}}">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label ">Additional Notes </label>
                        <input type="text" name="label2" class="form-control" value="{{$vendor_profile->label2??''}}">
                    </div>
                </div>
                </div>
                <div class="form-actions" id="add_space">
                    <button class="btn btn-success-light mt-3">Save & update</button>
                </div>
        </form>

        <div class="modal fade" id="cropImageModal" tabindex="-1" aria-labelledby="cropImageModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cropImageModalLabel">Crop Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="img-container">
                            <img id="imageToCrop" src="#" alt="Image to crop">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="cropAndUpload">Crop and Upload</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="cropImageModals" tabindex="-1" aria-labelledby="cropImageModalLabels" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cropImageModalLabels">Crop Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="img-containers">
                            <img id="imageToCrops" src="#" alt="Image to crop">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="cropAndUploads">Crop and Upload</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/moment.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/date-picker/spectrum.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/date-picker/jquery-ui.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/input-mask/jquery.maskedinput.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multiple-select.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/select2/select2.full.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/time-picker/jquery.timepicker.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/time-picker/toggles.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/chart/Chart.bundle.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/chart/utils.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/jquery.richtext.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/wysiwyag/wysiwyag.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/summernote/summernote-bs4.js') }}"></script>
<script src="{{ URL::asset('assets/js/summernote.js') }}"></script>
<script src="{{ URL::asset('assets/js/formeditor.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/multipleselect/multi-select.js') }}"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.min.js"></script>


<script>
const imageInput = document.getElementById('imageInput');
const cropperContainer = document.getElementById('cropperContainer');
let cropper;

imageInput.addEventListener('change', function() {
    const file = this.files[0];
    const reader = new FileReader();

    reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        cropperContainer.innerHTML = '';
        cropperContainer.appendChild(img);

        cropper = new Cropper(img, {
            aspectRatio: 1, // Set the aspect ratio as needed
            viewMode: 1, // Set the view mode as needed
        });
    };

    reader.readAsDataURL(file);
});

// Example using a button to crop and upload
// const cropButton = document.getElementById('cropButton');

cropButton.addEventListener('click', function() {
    const croppedCanvas = cropper.getCroppedCanvas();
    if (croppedCanvas) {
        croppedCanvas.toBlob(function(blob) {
            // Create a FormData object and append the blob data
            const formData = new FormData();
            formData.append('croppedImage', blob, 'cropped.jpg');

            // Use fetch to send the image to the server
            fetch('dashboard.vendorsettings.store', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // Handle the server response
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    }
});
</script>

<script>
$(document).ready(function() {
    let cropper;
    let croppedImageDataURL;

    // Initialize the Cropper.js instance when the modal is shown
    $('#cropImageModal').on('shown.bs.modal', function() {
        cropper = new Cropper($('#imageToCrop')[0], {
            aspectRatio: 1 / 1,
            viewMode: 1,
            autoCropArea: 0.8,
        });
    });

    // Destroy the Cropper.js instance when the modal is hidden
    $('#cropImageModal').on('hidden.bs.modal', function() {
        cropper.destroy();
        cropper = null;
    });

    // Show the image cropping modal when an image is selected
    $('#store_logo').on('change', function(event) {
        const file = event.target.files[0];
        const fileReader = new FileReader();

        fileReader.onload = function(e) {
            $('#imageToCrop').attr('src', e.target.result);
            $('#cropImageModal').modal('show');
        };

        fileReader.readAsDataURL(file);
    });

    // Handle the "Crop and Upload" button click
    $('#cropAndUpload').on('click', function() {
        croppedImageDataURL = cropper.getCroppedCanvas().toDataURL();
        uploadCroppedImage();
        $('#cropImageModal').modal('hide');
    });

    // Upload the cropped image to the server
    function uploadCroppedImage() {
        const formData = new FormData();


        formData.append('_token', $('input[name=_token]').val());
        formData.append('image', dataURLtoFile(croppedImageDataURL, 'cropped-image.png'));
        $.ajax({
            url: '{{ route('upload') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    // $('#croppedImage').attr('src', '{{url('/images/vendor/settings/')}}' + response.filename);
                    $('#croppedImage').attr(src = "{{url('vendor-shop/')}}" + response
                        .filename);
                    $('#croppedImage').show();
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
            },
        });
    }

    // Helper function to convert a data URL to a File object
    function dataURLtoFile(dataURL, filename) {
        const arr = dataURL.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], filename, {
            type: mime
        });
    }
});
</script>

<script>
const imageInput = document.getElementById('imageInput');
const cropperContainer = document.getElementById('cropperContainer');
let cropper;

imageInput.addEventListener('change', function() {
    const file = this.files[0];
    const reader = new FileReader();

    reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        cropperContainer.innerHTML = '';
        cropperContainer.appendChild(img);

        cropper = new Cropper(img, {
            aspectRatio: 1, // Set the aspect ratio as needed
            viewMode: 1, // Set the view mode as needed
        });
    };

    reader.readAsDataURL(file);
});

// Example using a button to crop and upload
const cropButtons = document.getElementById('cropButtons');

cropButtons.addEventListener('click', function() {
    const croppedCanvas = cropper.getCroppedCanvas();
    if (croppedCanvas) {
        croppedCanvas.toBlob(function(blob) {
            // Create a FormData object and append the blob data
            const formData = new FormData();
            formData.append('croppedImages', blob, 'cropped.jpg');

            // Use fetch to send the image to the server
            fetch('dashboard.vendorsettings.store', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // Handle the server response
                    console.log(data);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    }
});
</script>

<script>
document.getElementById('store_phone').addEventListener('input', function() {
    var value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
    this.value = value; // Update the input value

    var minDigits = 6;
    var maxDigits = 14;

    if (value.length < minDigits || value.length > maxDigits) {
        this.setCustomValidity('Please enter mobile number with 6 to 14 digits.');
    } else {
        this.setCustomValidity('');
    }
});
</script>

<script>
document.getElementById('phone').addEventListener('input', function() {
    var value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
    this.value = value; // Update the input value

    var minDigits = 6;
    var maxDigits = 14;

    if (value.length < minDigits || value.length > maxDigits) {
        this.setCustomValidity('Please enter mobile number with 6 to 14 digits.');
    } else {
        this.setCustomValidity('');
    }
});
</script>
<script>
$(document).ready(function() {
    let cropper;
    let croppedImageDataURL;

    // Initialize the Cropper.js instance when the modal is shown
    $('#cropImageModals').on('shown.bs.modal', function() {
        cropper = new Cropper($('#imageToCrops')[0], {
            aspectRatio: 4 / 3,
            viewMode: 1,
            autoCropArea: 0.8,
        });
    });

    // Destroy the Cropper.js instance when the modal is hidden
    $('#cropImageModals').on('hidden.bs.modal', function() {
        cropper.destroy();
        cropper = null;
    });

    // Show the image cropping modal when an image is selected
    $('#banner_profile').on('change', function(event) {
        const file = event.target.files[0];
        const fileReader = new FileReader();

        fileReader.onload = function(e) {
            $('#imageToCrops').attr('src', e.target.result);
            $('#cropImageModals').modal('show');
        };

        fileReader.readAsDataURL(file);
    });

    // Handle the "Crop and Upload" button click
    $('#cropAndUploads').on('click', function() {
        croppedImageDataURL = cropper.getCroppedCanvas().toDataURL();
        uploadCroppedImage();
        $('#cropImageModals').modal('hide');
    });

    // Upload the cropped image to the server
    function uploadCroppedImage() {
        const formData = new FormData();
        formData.append('_token', $('input[name=_token]').val());
        formData.append('image', dataURLtoFile(croppedImageDataURL, 'cropped-image.png'));
        $.ajax({
            url: '{{ route('uploads') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    // $('#croppedImages').attr('src', "{{ url('/images/vendor/settings/') }}" + '/' +
                    $('#croppedImages').attr('src', "{{ url('vendor-shop/') }}" + '/' +
                        response.filename);
                    $('#croppedImages').show();
                }
            },
            error: function(xhr, status, error) {
                // Handle errors
            },
        });
    }

    // Helper function to convert a data URL to a File object
    function dataURLtoFile(dataURL, filename) {
        const arr = dataURL.split(',');
        const mime = arr[0].match(/:(.*?);/)[1];
        const bstr = atob(arr[1]);
        let n = bstr.length;
        const u8arr = new Uint8Array(n);

        while (n--) {
            u8arr[n] = bstr.charCodeAt(n);
        }

        return new File([u8arr], filename, {
            type: mime
        });
    }
});
</script>
@endsection