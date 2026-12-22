@extends('layout.backend')
@section('title', 'Ceremony Slide - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremony_slide') }}" style="color: black">Ceremony Slide</a>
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
                        <input type="hidden" name="ceremony_slide_id" value="{{ $ceremony_slides->ceremony_slide_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><span
                                        style="color:red;">*</span><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option> {{ $competition->competition_slug }} -
                                            {{ $competition->competition_fullname }}
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="schedule_list">Schedule Name<span style="color:red;">*</span></label><br>
                                    <select name="schedule_list" id="schedule_list" class="form-control" disabled>
                                        <option>{{ $competition->schedule_name }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="slidetype_list">Slide Type<span style="color:red;">*</span></label><br>
                                    <select name="slidetype_list" id="slidetype_list" class="form-control" disabled>
                                        <option>{{ $ceremony_slides->slide_type }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="slide_order">Slide Order</label>
                                    <input type="number" class="form-control" id="slide_order" name="slide_order"
                                        placeholder="Slide Order" autocomplete="off" min="1"
                                        value="{{ $ceremony_slides->slide_order }}">
                                </div>
                                <div class="form-group">
                                    <label for="header_text">Header</label>
                                    <input type="text" class="form-control" id="header_text" name="header_text"
                                        placeholder="Header" value="{{ $ceremony_slides->header }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="performer_name">Performer Name</label>
                                    <input type="text" class="form-control" id="performer_name" name="performer_name"
                                        placeholder="Performer Name" value="{{ $ceremony_slides->performer_name }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="speaker_text">Speaker Name</label>
                                    <input type="text" class="form-control" id="speaker_text" name="speaker_text"
                                        placeholder="Speaker Name" value="{{ $ceremony_slides->speaker_name }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="speaker_position">Speaker Position</label>
                                    <input type="text" class="form-control" id="speaker_position" name="speaker_position"
                                        placeholder="Speaker Position" value="{{ $ceremony_slides->speaker_position }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="province_text">Province Name</label>
                                    <input type="text" class="form-control" id="province_text" name="province_text"
                                        placeholder="Province Name" value="{{ $ceremony_slides->province_name }}"
                                        autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="choir_text">Choir Name</label>
                                    <input type="text" class="form-control" id="choir_text" name="choir_text"
                                        placeholder="Choir Name" value="{{ $ceremony_slides->choir_name }}"
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="choir_from_text">Choir From</label>
                                    <input type="text" class="form-control" id="choir_from_text"
                                        name="choir_from_text" placeholder="Choir From"
                                        value="{{ $ceremony_slides->from }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="choir_conductor_text">Choir Conductor</label>
                                    <input type="text" class="form-control" id="choir_conductor_text"
                                        name="choir_conductor_text" placeholder="Choir Conductor"
                                        value="{{ $ceremony_slides->conductor }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">Image </label>
                                    <div class="col-12">
                                        <div id="previewImage">
                                            <img id="image_preview" src="{{ $ceremony_slides->image_url }}"
                                                alt="Image" style="width: 500px; height:200px;">
                                        </div>
                                    </div>

                                    <input type="hidden" name="existing_image"
                                        value="{{ $ceremony_slides->image_url }}">

                                    <div class="col-12" style="margin-top:15px;">
                                        <input type="file" name="new_image" id="new_image" class="form-control"
                                            accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('ceremony_slide') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCS()">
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
            $('select[name=slidetype_list').select2({
                placeholder: 'Choose Slide Type',
                allowClear: true,
            });

            $("#new_image").change(function() {
                loadImage(this, 'image_preview');
                $('#previewImage').show();
            }).trigger('change');

        });
        var loadImage = function(input, target_id) {
            var _URL = window.URL || window.webkitURL;

            // var file, img;
            var file = input.files[0];
            if (file) {
                var img = new Image();
                img.src = _URL.createObjectURL(file);

                img.onload = function() {
                    /* show image */
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#' + target_id).attr('src', e.target.result);
                    };

                    reader.readAsDataURL(input.files[0]);
                };
            }
        };

        var editCS = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=ceremony_slide_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/ceremony_slide/" + recordID, formData, settings)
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
    </script>
@endsection
