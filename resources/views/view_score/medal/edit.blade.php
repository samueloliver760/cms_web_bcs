@extends('layout.backend')
@section('title', 'Medal - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('medal') }}" style="color: black">Medal</a>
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
                        <input type="hidden" name="medal_id" value="{{ $medal->medal_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="medal_name">Medal Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="medal_name" name="medal_name"
                                        value="{{ $medal->medal_name }}" autocomplete="off" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="score_format">Score Format<span style="color:red;">*</span></label>
                                    <select name="score_format" id="score_format" class="form-control" disabled>
                                        <option></option>
                                        <option value="40" {{ $medal->score_format == '40' ? 'selected' : '' }}>40
                                        </option>
                                        <option value="100" {{ $medal->score_format == '100' ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="score_lower">Minimum Score<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="score_lower" name="score_lower"
                                        value="{{ $medal->score_lower }}" autocomplete="off" step=".01">
                                </div>
                                <div class="form-group">
                                    <label for="score_higher">Maximum Score<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="score_higher" name="score_higher"
                                        value="{{ $medal->score_higher }}" autocomplete="off" step=".01">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('medal') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editMedal()">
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
            $('select[name=score_format').select2({
                placeholder: 'Choose Score Format',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            })
        });

        var editMedal = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=medal_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/medal/" + recordID, formData, settings)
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
