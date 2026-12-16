@extends('layout.backend')
@section('title', 'Competition - Edit')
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
                        <input type="hidden" name="competition_id" value="{{ $competition->competition_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_name">Competition Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="competition_name" name="competition_name"
                                        placeholder="Competition Name" autocomplete="off"
                                        value="{{ $competition->competition_fullname }}">
                                </div>

                                <div class="form-group">
                                    <label for="competition_slug">Competition Slug<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="competition_slug" name="competition_slug"
                                        placeholder="Competition Slug" autocomplete="off"
                                        value="{{ $competition->competition_slug }}">
                                </div>

                                <div class="form-group">
                                    <label for="competition_year">Competition Year<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker-year" id="competition_year"
                                        name="competition_year" placeholder="Competition Year" autocomplete="off"
                                        value="{{ $competition->competition_year }}">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Competition Date<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control datepicker-start" id="start_date"
                                            name="start_date" placeholder="Start Date" autocomplete="off"
                                            value="{{ date('d/m/Y', strtotime($competition->competition_start)) }}">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control datepicker-end" id="end_date"
                                            name="end_date" placeholder="End Date" autocomplete="off"
                                            value="{{ date('d/m/Y', strtotime($competition->competition_end)) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_website">Competition Website</label>
                                    <input type="text" class="form-control" id="competition_website"
                                        name="competition_website" placeholder="Competition Website" autocomplete="off"
                                        value="{{ $competition->competition_website }}">
                                </div>
                                <div class="form-group">
                                    <label for="is_finished">Is Finished </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $competition->is_finished == true ? 'checked' : '' }}
                                                name="is_finished" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $competition->is_finished == false ? 'checked' : '' }}
                                                name="is_finished" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $competition->is_active == true ? 'checked' : '' }}
                                                name="is_active" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $competition->is_active == false ? 'checked' : '' }}
                                                name="is_active" value="FALSE">No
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
                                    onclick="editComp()">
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
            $('.datepicker-start').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('.datepicker-end').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('.datepicker-year').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true
            });
        });

        var editComp = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=competition_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/competition/" + recordID, formData, settings)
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

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('city_type_classification');
            const changeRadio = document.getElementById('edit_citytype')

            if (passFiled.value === '1') {
                changeRadio.hidden = false;
            } else {
                changeRadio.hidden = true;
            }
        })

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('province_classification');
            const changeRadio = document.getElementById('edit_province')

            if (passFiled.value === '1') {
                changeRadio.hidden = false;
            } else {
                changeRadio.hidden = true;
            }
        })
    </script>
@endsection
