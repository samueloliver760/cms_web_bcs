@extends('layout.backend')
@section('title', 'Venue - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('venue') }}" style="color: black">Venue</a>
                </li>
                <li class="active">
                    <strong>Create New Data</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-catalog"></span>
                        Create New Data
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="venue_name">Venue Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="venue_name" name="venue_name"
                                        placeholder="Venue Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="city_list">City Name</label><span style="color:red;">*</span><br>
                                    <select name="city_list" id="city_list" class="form-control">
                                        <option></option>
                                        @foreach ($city as $cty)
                                            <option value={{ $cty->city_id }}>{{ $cty->city_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="venue_address">Venue Address<span style="color:red;">*</span></label>
                                    <textarea class="form-control" id="venue_address" name="venue_address" cols="10" rows="5"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="venue_acryonym">Venue Acronym</label>
                                    <input type="text" class="form-control" id="venue_acryonym" name="venue_acryonym"
                                        placeholder="Venue Acronym" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="venue_name">Venue Map<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="venue_map" name="venue_map"
                                        placeholder="Venue Map" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="venue_photo">Venue Photo</label>
                                    <input type="file" id="venue_photo" name="venue_photo[]" class="form-control"
                                        accept="image/*" multiple>
                                    <br>
                                    <div id="venue_photo_preview" class="preview-grid mt-2"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('venue') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_venue()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Submit New Data
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('select[name=city_list').select2({
                placeholder: 'Choose City',
                allowClear: true,
            });
        });

        var create_venue = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/venue", formData, settings)
                .then(function(response) {
                    if (response.data.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: 'Success',
                            text: 'New data has been added !',
                            confirmButtonText: 'Ok'
                        }).then(function() {
                            window.location.replace(response.data.intended_url);
                        });
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.data.message,
                        });
                    }
                    $("#btnSave").removeAttr('disabled');
                })
                .catch(function(error) {
                    if (error.response) {
                        switch (error.response.status) {
                            case 422:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: 'Failed form validation. Please check your input',
                                });
                                break;

                            case 500:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: 'Something went wrong',
                                });
                                break;

                            default:
                                swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: 'Something went wrong',
                                });
                                break;
                        }
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Network Error",
                            text: 'Could not connect to server',
                        });
                    }

                    $("#btnSave").removeAttr('disabled');
                });
        }

        const venuePhotoInput = document.getElementById('venue_photo');
        const venuePhotoPreview = document.getElementById('venue_photo_preview');
        const venuePhotoDT = new DataTransfer();

        const MAX_PHOTOS = 6;
        const MAX_DIMENSION = 1600; // Max width or height in pixels
        const JPEG_QUALITY = 0.8; // 80% quality (~200-400 KB per photo)

        venuePhotoInput.addEventListener('change', async function(e) {
            const selectedFiles = Array.from(e.target.files);
            const submitBtn = venuePhotoInput.closest('form')?.querySelector('[type="submit"]');

            if (submitBtn) submitBtn.disabled = true;

            try {
                for (const file of selectedFiles) {
                    if (!file.type.startsWith('image/')) continue;

                    const compressedFile = await compressImage(file, MAX_DIMENSION, JPEG_QUALITY);
                    venuePhotoDT.items.add(compressedFile);
                }

                venuePhotoInput.files = venuePhotoDT.files;
                renderVenuePreviews();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });

        function compressImage(file, maxDimension, quality) {
            return new Promise((resolve, reject) => {
                const objectUrl = URL.createObjectURL(file);
                const img = new Image();

                img.onload = () => {
                    URL.revokeObjectURL(objectUrl);

                    let {
                        width,
                        height
                    } = img;

                    // Scale down proportionally only if larger than maxDimension
                    if (width > maxDimension || height > maxDimension) {
                        if (width > height) {
                            height = Math.round((height * maxDimension) / width);
                            width = maxDimension;
                        } else {
                            width = Math.round((width * maxDimension) / height);
                            height = maxDimension;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;

                    const ctx = canvas.getContext('2d');
                    // Fill white background so transparent PNGs don't turn black in JPEG
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, width, height);
                    ctx.drawImage(img, 0, 0, width, height);

                    canvas.toBlob(
                        (blob) => {
                            if (!blob) {
                                reject(new Error('Image compression failed.'));
                                return;
                            }

                            const baseName = file.name.replace(/\.[^/.]+$/, '');
                            const compressedFile = new File([blob], `${baseName}.jpg`, {
                                type: 'image/jpeg',
                                lastModified: Date.now(),
                            });

                            resolve(compressedFile);
                        },
                        'image/jpeg',
                        quality
                    );
                };

                img.onerror = () => {
                    URL.revokeObjectURL(objectUrl);
                    reject(new Error('Failed to load image.'));
                };

                img.src = objectUrl;
            });
        }

        function renderVenuePreviews() {
            venuePhotoPreview.innerHTML = '';

            Array.from(venuePhotoDT.files).forEach((file, index) => {
                const wrapper = document.createElement('div');
                wrapper.className = 'preview-item';

                const img = document.createElement('img');
                const objectUrl = URL.createObjectURL(file);
                img.src = objectUrl;
                img.onload = () => URL.revokeObjectURL(objectUrl);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-btn';
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', () => {
                    venuePhotoDT.items.remove(index);
                    venuePhotoInput.files = venuePhotoDT.files;
                    renderVenuePreviews();
                });

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                venuePhotoPreview.appendChild(wrapper);
            });
        }
    </script>
@endsection
