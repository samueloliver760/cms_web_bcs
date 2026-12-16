@extends('layout.backend')
@section('title', 'Competition Type - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('competition_type') }}" style="color: black">Competition Type</a>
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
                        <input type="hidden" name="comptype_id" value="{{ $comptype->comptype_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="comptype_name">Competition Type Name<span
                                            style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="comptype_name" name="comptype_name"
                                        value="{{ $comptype->comtype_name }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="is_grandprix">Has Grand Prix Round ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $comptype->is_grandprix == 1 ? 'checked' : '' }}
                                                name="is_grandprix" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $comptype->is_grandprix == 0 ? 'checked' : '' }}
                                                name="is_grandprix" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_ch">Has Championship Round ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $comptype->is_championship == 1 ? 'checked' : '' }}
                                                name="is_ch" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $comptype->is_championship == 0 ? 'checked' : '' }}
                                                name="is_ch" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('competition_type') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCompType()">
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
        var editCompType = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=comptype_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/competition_type/" + recordID, formData, settings)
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
                            title: "Error!",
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
                                    title: "Error!",
                                    text: "Failed form validation. Please check your input",
                                });

                                break;
                            case 500:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error!",
                                    text: "Something went wrong",
                                });
                                break;
                            default:
                                Swal.fire({
                                    icon: 'error',
                                    title: "Error!",
                                    text: "Failed form validation. Please check your input",
                                });
                                break;
                        }
                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Error!",
                            text: 'Could not connect to server',
                        });
                    }
                    $("#btnSave").removeAttr('disabled');
                });
        };
    </script>
@endsection
