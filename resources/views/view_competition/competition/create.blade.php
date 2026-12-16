@extends('layout.backend')
@section('title', 'Competition - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('competition') }}" style="color: black">Competition</a>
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
                                    <label for="competition_name">Competition Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="competition_name" name="competition_name"
                                        placeholder="Competition Name" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="competition_slug">Competition Slug<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="competition_slug" name="competition_slug"
                                        placeholder="Competition Slug" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="competition_year">Competition Year<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker-year" id="competition_year"
                                        name="competition_year" placeholder="Competition Year" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Competition Date<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control datepicker-start" id="start_date"
                                            name="start_date" placeholder="Start Date" autocomplete="off">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control datepicker-end" id="end_date"
                                            name="end_date" placeholder="End Date" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_website">Competition Website</label>
                                    <input type="text" class="form-control" id="competition_website"
                                        name="competition_website" placeholder="Competition Website" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="is_finished">Is Finished</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_finished" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_finished" value="FALSE" checked>No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE" checked>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('competition') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createComp()">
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
            $('.datepicker-start').datepicker({
                format: 'dd/mm/yyyy'
            });

            $('.datepicker-end').datepicker({
                format: 'dd/mm/yyyy'
            });

            $('.datepicker-year').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true
            });

        });

        var createComp = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/competition", formData, settings)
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
    </script>
@endsection
