@extends('layout.backend')
@section('title', 'Country - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('country') }}" style="color: black">Country</a>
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
                    <form id="main_form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="country_id" value="{{ $country->country_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="country_name">Country Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="country_name" name="country_name"
                                        placeholder="Country Name" autocomplete="off" value="{{ $country->country_name }}">
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">Flag <span
                                            style="color: red;">*</span></label>
                                    <div class="col-12">
                                        <div id="previewFlag">
                                            <img id="flag_preview" src="{{ $country->country_flag }}" alt="Flag"
                                                style="width: 100px; height:100px;">
                                        </div>
                                    </div>

                                    <input type="hidden" name="existing_flag" value="{{ $country->country_flag }}">

                                    <div class="col-12" style="margin-top:15px;">
                                        <input type="file" name="new_flag" id="flag" class="form-control"
                                            accept="image/*">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="country_code">Country Code (3 letter format)</label>
                                    <input type="text" class="form-control" id="country_code" name="country_code"
                                        placeholder="Country Code" autocomplete="off" value="{{ $country->country_code }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('country') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCountry()">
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
            $('select[name=country_list').select2({
                placeholder: 'Choose Country',
                allowClear: true,
            })

            $("#flag").change(function() {
                loadImage(this, 'flag_preview');
                $('#previewflag').show();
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

        var editCountry = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=country_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/country/" + recordID, formData, settings)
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
