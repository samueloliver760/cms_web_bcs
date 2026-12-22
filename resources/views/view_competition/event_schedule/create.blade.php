@extends('layout.backend')
@section('title', 'Event Schedule - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_schedule') }}" style="color: black">Event Schedule</a>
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
                                            <option value={{ $cpt->competition_id }}> {{ $cpt->competition_slug }} -
                                                {{ $cpt->competition_fullname }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="schedule_name">Schedule Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="schedule_name" name="schedule_name"
                                        placeholder="Schedule Name" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="schedule_desc">Schedule Description</label>
                                    <textarea class="form-control" id="schedule_desc" name="schedule_desc" cols="10" rows="5"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="schedule_type">Schedule Type<span style="color:red;">*</span></label>
                                    <select name="schedule_type" id="schedule_type" class="form-control">
                                        <option></option>
                                        <option value="competition">Competition</option>
                                        <option value="ceremony">Ceremony</option>
                                        <option value="concert">Concert</option>
                                        <option value="conference">Conference</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="schedule_date">Schedule Date<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker" id="schedule_date"
                                        name="schedule_date" placeholder="Schedule Date" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Schedule Time<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time"
                                            placeholder="Start Time">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="end_time" name="end_time"
                                            placeholder="End Time">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="venue_list">Venue Name<span style="color:red;">*</span></label><br>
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
                                <a href="{{ url('event_schedule') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createES()">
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

            $('select[name=venue_list]').select2({
                placeholder: 'Choose Venue',
                allowClear: true,
            });

            $('select[name=schedule_type]').select2({
                placeholder: 'Choose Schedule Type',
            });

            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('#start_time').datetimepicker({
                format: 'HH:mm'
            });

            $('#end_time').datetimepicker({
                format: 'HH:mm'
            });
        });

        var createES = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_schedule", formData, settings)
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
