@extends('layout.backend')
@section('title', 'Competition Venue - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('competition_venue') }}" style="color: black">Competition Venue</a>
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
                        <input type="hidden" name="compvenue_id" value="{{ $compvenue->compvenue_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option value={{ $competition->competition_id }}>
                                            {{ $competition->competition_slug }} - {{ $competition->competition_fullname }}
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="venue_list">Venue Name</label><br>
                                    <select name="venue_list" id="venue_list" class="form-control">
                                        <option></option>
                                        @foreach ($venues as $vn)
                                            <option value={{ $vn->venue_id }}
                                                {{ $vn->venue_id == $compvenue->venue_id ? 'selected' : '' }}>
                                                {{ $vn->venue_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="venue_status">Venue Status</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" disabled name="venue_status" value="Main"
                                                {{ $compvenue->venue_status == 'Main' ? 'checked' : ' ' }}>Main
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" disabled name="venue_status" value="Sub"
                                                {{ $compvenue->venue_status == 'Sub' ? 'checked' : ' ' }}>Sub
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('competition_venue') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCompVenue()">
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
            $('select[name=venue_list').select2({
                placeholder: 'Choose Venue',
                allowClear: true,
            })

            $('select[name=competition_list]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            })
        });

        var editCompVenue = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=compvenue_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/competition_venue/" + recordID, formData, settings)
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
