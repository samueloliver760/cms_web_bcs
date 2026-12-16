@extends('layout.backend')
@section('title', 'Event Festival - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_festival') }}" style="color: black">Event Festival</a>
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
                                    <label for="competition_list">Competition Name<span
                                            style="color:red;">*</span></label><br>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}>{{ $cpt->competition_fullname }}
                                                ({{ $cpt->competition_slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="festival_list">Festival Name<span style="color:red;">*</span></label>
                                    <select name="festival_list" id="festival_list" class="form-control">
                                        <option></option>
                                        @foreach ($festival as $fsv)
                                            <option value={{ $fsv->festival_id }}>{{ $fsv->festival_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="festival_desc">Festival Description</label>
                                    <textarea class="form-control" id="festival_desc" name="festival_desc" cols="10" rows="5"></textarea>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="festival_date">Festival Date<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker" id="festival_date"
                                        name="festival_date" placeholder="Schedule Date" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Festival Time<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="festival_time"
                                            name="festival_time" placeholder="Time" autocomplete="off"
                                            style="text-align: left;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="venue_list">Venue</label><br>
                                    <select name="venue_list" id="venue_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="venue_room">Venue Room</label>
                                    <input type="text" class="form-control" id="venue_room" name="venue_room"
                                        placeholder="Venue Room" autocomplete="off">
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
                                <a href="{{ url('event_festival') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createEF()">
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
            $('select[name=competition_list]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=festival_list]').select2({
                placeholder: 'Choose Festival',
                allowClear: true,
            });

            $('select[name=venue_list]').select2({
                placeholder: 'Choose Venue',
                allowClear: true,
            });

            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('#festival_time').datetimepicker({
                format: 'HH:mm'
            });

        });

        var createEF = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_festival", formData, settings)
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


        $('#competition_list').on('change', function() {
            let competition_id = $('#competition_list').val();

            $('#venue_list').empty();
            $('#venue_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getVenue/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#venue_list').empty();
                    $('#venue_list').append('<option value="">Select Venue</option>');

                    $.each(response, function(index, venue) {
                        $('#venue_list').append(
                            '<option value="' + venue.compvenue_id + '">' +
                            venue.venue_name + '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
