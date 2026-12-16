@extends('layout.backend')
@section('title', 'Venue - Edit')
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
                    <strong>Edit Data</strong>
                </li>
            </ol>
        </div>
    </div>
    <div class="row row-cards-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        Edit Data
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <input type="hidden" name="venue_id" value="{{ $venue->venue_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="venue_name">Venue Name</label>
                                    <input type="text" class="form-control" id="venue_name" name="venue_name"
                                        value="{{ $venue->venue_name }}" autocomplete="off" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="city_list">City Name</label> <br>
                                    <select name="city_list" id="city_list" class="form-control" disabled>
                                        <option>{{ $city->city_name }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="venue_address">Venue Address</label>
                                    <textarea class="form-control" id="venue_address" name="venue_address" cols="5" rows="3">{{ $venue->venue_fulladdress }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="venue_map">Venue Map</label>
                                    <input type="text" class="form-control" id="venue_map" name="venue_map"
                                        value="{{ $venue->venue_maps }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="venue_acronym">Venue Acronym</label>
                                    <input type="text" class="form-control" id="venue_acronym" name="venue_acronym"
                                        value="{{ $venue->venue_acronym }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="venue_photo">Venue Photo <small class="text-muted">(Max 6
                                            photos)</small></label>
                                    <input type="file" id="venue_photo" name="venue_photo[]" class="form-control"
                                        accept="image/*" multiple>

                                    <div id="venue_photo_preview" class="preview-grid mt-2">
                                        @php
                                            $existingPhotos = is_array($venue->venue_photos)
                                                ? $venue->venue_photos
                                                : json_decode($venue->venue_photos, true) ?? [];
                                        @endphp

                                        @foreach ($existingPhotos as $photoUrl)
                                            <div class="preview-item existing-photo-item">
                                                <img src="{{ $photoUrl }}" alt="Venue Photo">
                                                <input type="hidden" name="existing_photos[]" value="{{ $photoUrl }}">
                                                <button type="button" class="remove-btn remove-existing-btn"
                                                    title="Remove photo">×</button>
                                            </div>

                                            <br>
                                        @endforeach

                                        <div id="new_photo_preview" class="new-preview-wrapper"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('venue') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editVenue()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Submit Changes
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
            })

            $('select[name=competition_list]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            })
        });

        var editVenue = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=venue_id]").val();

            var formData = new FormData($("form#main_form")[0]);

            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/venue/" + recordID, formData, settings)
                .then(function(response) {
                    if (response.data.status == 1) {
                        swal.fire({
                            icon: "success",
                            title: 'Success',
                            text: 'Selected data has been edited !',
                            confirmButtonText: 'Ok'
                        }).then(function() {
                            window.location.replace(response.data.intended_url);
                        });
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Error !",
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
                                    text: "Failed form validation. Please check your input",
                                });

                                break;
                            case 500:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: "Something went wrong",
                                });
                                break;
                            default:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: "Failed form validation. Please check your input",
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
        };


        const venuePhotoInput = document.getElementById('venue_photo');
        const venuePhotoPreview = document.getElementById('venue_photo_preview');
        const newPhotoPreview = document.getElementById('new_photo_preview');
        const venuePhotoDT = new DataTransfer();

        const MAX_PHOTOS = 6;
        const MAX_DIMENSION = 1600;
        const JPEG_QUALITY = 0.8;

        // Remove existing saved photos from the DOM (also removes their hidden existing_photos[] input)
        venuePhotoPreview.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-existing-btn')) {
                e.target.closest('.existing-photo-item').remove();
            }
        });

        venuePhotoInput.addEventListener('change', async function(e) {
            const selectedFiles = Array.from(e.target.files);
            const submitBtn = venuePhotoInput.closest('form')?.querySelector('[type="submit"]');

            if (submitBtn) submitBtn.disabled = true;

            try {
                for (const file of selectedFiles) {
                    if (!file.type.startsWith('image/')) continue;

                    const existingCount = document.querySelectorAll('.existing-photo-item').length;
                    if (existingCount + venuePhotoDT.items.length >= MAX_PHOTOS) {
                        alert(`Maximum ${MAX_PHOTOS} photos allowed (including existing photos).`);
                        break;
                    }

                    const compressedFile = await compressImage(file, MAX_DIMENSION, JPEG_QUALITY);
                    venuePhotoDT.items.add(compressedFile);
                }

                venuePhotoInput.files = venuePhotoDT.files;
                renderNewVenuePreviews();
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

        function renderNewVenuePreviews() {
            newPhotoPreview.innerHTML = '';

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
                    renderNewVenuePreviews();
                });

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                newPhotoPreview.appendChild(wrapper);
            });
        }
    </script>
@endsection
