@extends('layout.backend')
@section('title', 'Education Program - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('education_program') }}" style="color: black">Education Program</a>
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
                        <input type="hidden" name="edupro_id" value="{{ $education_program->edupro_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edupro_name">Education Program Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="edupro_name" name="edupro_name"
                                        value="{{ $education_program->edupro_name }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="edupro_desc">Education Program Description</label>
                                    <textarea class="form-control" id="edupro_desc" name="edupro_desc" cols="10" rows="5">{{ $education_program->edupro_desc }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="is_participant">Participant can join ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $education_program->is_participant == true ? 'checked' : '' }}
                                                name="is_participant" value="1">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $education_program->is_participant == false ? 'checked' : '' }}
                                                name="is_participant" value="0">No
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_public">Public can join ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $education_program->is_public == true ? 'checked' : '' }}
                                                name="is_public" value="1">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $education_program->is_public == false ? 'checked' : '' }}
                                                name="is_public" value="0">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('education_program') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editEduPro()">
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
        var editEduPro = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=edupro_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/education_program/" + recordID, formData, settings)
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
                            title: "Error",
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
