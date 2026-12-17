@extends('layout.backend')
@section('title', 'Event Schedule - Edit')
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
                        <input type="hidden" name="eventschedule_id" value="{{ $event_schedule->eventschedule_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}
                                                {{ $cpt->competition_id == $event_schedule->competition_id ? 'selected' : '' }}>
                                                {{ $cpt->competition_fullname }}
                                                ({{ $cpt->competition_slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="schedule_name">Schedule Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="schedule_name" name="schedule_name"
                                        placeholder="Schedule Name" autocomplete="off"
                                        value="{{ $event_schedule->schedule_name }}">
                                </div>

                                <div class="form-group">
                                    <label for="schedule_desc">Schedule Description</label>
                                    <textarea class="form-control" id="schedule_desc" name="schedule_desc" cols="10" rows="5">{{ $event_schedule->schedule_desc }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="schedule_type">Schedule Type</label>
                                    <select name="schedule_type" id="schedule_type" class="form-control" disabled>
                                        <option></option>
                                        <option value="competition"
                                            {{ $event_schedule->schedule_type == 'competition' ? 'selected' : '' }}>
                                            Competition
                                        </option>
                                        <option value="ceremony"
                                            {{ $event_schedule->schedule_type == 'ceremony' ? 'selected' : '' }}>
                                            Ceremony</option>
                                        <option value="concert"
                                            {{ $event_schedule->schedule_type == 'concert' ? 'selected' : '' }}>
                                            Concert</option>
                                        <option value="conference"
                                            {{ $event_schedule->schedule_type == 'conference' ? 'selected' : '' }}>
                                            Conference</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="schedule_date">Schedule Date<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker" id="schedule_date"
                                        name="schedule_date" placeholder="Schedule Date" autocomplete="off"
                                        value="{{ date('d/m/Y', strtotime($event_schedule->schedule_date)) }}">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Schedule Time<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="start_time" name="start_time"
                                            placeholder="Start Time" value="{{ $event_schedule->start_time }}">
                                        <div class="input-group-addon">-</div>
                                        <input type="text" class="form-control timepic" id="end_time" name="end_time"
                                            placeholder="End Time" value="{{ $event_schedule->end_time }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="venue_list">Venue Name<span style="color:red;">*</span></label><br>
                                    <select name="venue_list" id="venue_list" class="form-control">
                                        <option></option>
                                        @foreach ($venue as $vn)
                                            <option value={{ $vn->compvenue_id }}
                                                {{ $vn->compvenue_id == $event_schedule->event_venue ? 'selected' : '' }}>
                                                {{ $vn->venue_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="venue_room">Venue Room</label>
                                    <input type="text" class="form-control" id="venue_room" name="venue_room"
                                        placeholder="Venue Room" autocomplete="off"
                                        value="{{ $event_schedule->venue_room }}">
                                </div>

                                <div class="form-group">
                                    <label for="is_active">Is Active </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $event_schedule->is_active == true ? 'checked' : ' ' }} name="is_active"
                                                value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $event_schedule->is_active == false ? 'checked' : ' ' }}
                                                name="is_active" value="FALSE">No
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
                                    onclick="editES()">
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
            $('select[name=competition_list').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            })

            $('select[name=venue_list]').select2({
                placeholder: 'Choose Venue',
                allowClear: true,
            })


            $('select[name=schedule_type]').select2({
                placeholder: 'Choose Schedule Type',
                allowClear: true,
            })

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

        var editES = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=eventschedule_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_schedule/" + recordID, formData, settings)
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
