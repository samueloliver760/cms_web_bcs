@extends('layout.backend')
@section('title', 'Country - Create')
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
                                    <label for="country_name">Country Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="country_name" name="country_name"
                                        placeholder="Country Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">Flag <span
                                            style="color: red;">*</span></label>
                                    <div class="col-12">
                                        <div id="previewFlag">
                                            <img id="flag_preview" src="" alt="Flag"
                                                style="width: 150px; height:200px;">
                                        </div>
                                    </div>
                                    <div class="col-12" style="margin-top:15px;">
                                        <input type="file" name="flag" id="flag" class="form-control"
                                            accept="image/*">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="country_code">Country Code (3 letter format)</label>
                                    <input type="text" class="form-control" id="country_code" name="country_code"
                                        placeholder="Country Code" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('country') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_country()">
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
            $('select[name=country_list').select2({
                placeholder: 'Choose Country',
                allowClear: true,
            });

            $('select[name=province_list').select2({
                placeholder: 'Choose Province',
                allowClear: true,
            });

        });

        $("#flag").change(function() {
            if ($("#flag").val() == '') {
                $('#previewFlag').hide();
            } else {
                loadImage(this, 'flag_preview');
                $('#previewFlag').show();
            }
        }).trigger('change');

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

        var create_country = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/country", formData, settings)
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

        $('#country_list').on('change', function() {
            let country_id = $('#country_list').val();

            $('#province_list').empty();
            $('#province_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getProvince/' + country_id,
                type: 'GET',
                success: function(response) {

                    $('#province_list').empty();
                    $('#province_list').append('<option value="">Select Province</option>');

                    $.each(response, function(index, provinces) {
                        $('#province_list').append(
                            '<option value="' + provinces.province_id + '">' +
                            provinces.province_name + '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
