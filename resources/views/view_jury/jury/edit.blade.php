@extends('layout.backend')
@section('title', 'Jury - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('jury') }}" style="color: black">Jury</a>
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
                        <input type="hidden" name="jury_id" value="{{ $jury->jury_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="jury_name">Jury Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="jury_name" name="jury_name"
                                        placeholder="Jury Name" autocomplete="off" value="{{ $jury->jury_name }}">
                                </div>
                                <div class="form-group">
                                    <label for="country_list">Country Name</label><br>
                                    <select name="country_list" id="country_list" class="form-control">
                                        <option></option>
                                        @foreach ($country as $cou)
                                            <option value={{ $cou->country_id }}
                                                {{ $cou->country_id == $jury->country_id ? 'selected' : '' }}>
                                                {{ $cou->country_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="image" class="control-label">Jury Photo <span
                                            style="color: red;">*</span></label>
                                    <div class="col-12">
                                        <div id="previewJury">
                                            <img id="jury_preview" src="{{ $jury->jury_photo }}" alt="Jury Photo"
                                                style="width: 100px; height:100px;">
                                        </div>
                                    </div>

                                    <input type="hidden" name="existing_jury" value="{{ $jury->jury_photo }}">

                                    <div class="col-12" style="margin-top:15px;">
                                        <input type="file" name="new_jury" id="new_jury" class="form-control"
                                            accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('jury') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editJury()">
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

            $("#new_jury").change(function() {
                loadImage(this, 'jury_preview');
                $('#previewJury').show();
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

        var editJury = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=jury_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/jury/" + recordID, formData, settings)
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
