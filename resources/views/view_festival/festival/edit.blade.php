@extends('layout.backend')
@section('title', 'Festival - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('festival') }}" style="color: black">Festival</a>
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
                        <input type="hidden" name="festival_id" value="{{ $festival->festival_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="festival_name">Festival Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="festival_name" name="festival_name"
                                        value="{{ $festival->festival_name }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="festival_desc">Festival Description</label>
                                    <textarea class="form-control" id="festival_desc" name="festival_desc" cols="10" rows="5">{{ $festival->festival_desc }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('festival') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editFestival()">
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
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            })
        });
        var editFestival = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=festival_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/festival/" + recordID, formData, settings)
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
