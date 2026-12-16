@extends('layout.backend')
@section('title', 'Event Festival - Edit')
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
                        <input type="hidden" name="eventfestival_id" value="{{ $event_festival->evfestival_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}
                                                {{ $cpt->competition_id == $event_festival->competition_id ? 'selected' : '' }}>
                                                {{ $cpt->competition_fullname }}
                                                ({{ $cpt->competition_slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="festival_list">Festival Name<span style="color:red;">*</span></label>
                                    <select name="festival_list" id="festival_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($festival as $fst)
                                            <option value={{ $fst->festival_id }}
                                                {{ $fst->festival_id == $event_festival->festival_id ? 'selected' : '' }}>
                                                {{ $fst->festival_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="evfestival_desc">Festival Description</label>
                                    <textarea class="form-control" id="evfestival_desc" name="evfestival_desc" cols="10" rows="5">{{ $event_festival->evfestival_desc }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="festival_date">Festival Date<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker" id="festival_date"
                                        name="festival_date" placeholder="Festival Date" autocomplete="off"
                                        value="{{ date('d/m/Y', strtotime($event_festival->festival_date)) }}">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Schedule Time<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="festival_time"
                                            name="festival_time" placeholder="Time" style="text-align: left;"
                                            value="{{ $event_festival->festival_time }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="venue_list">Venue<span style="color:red;">*</span></label><br>
                                    <select name="venue_list" id="venue_list" class="form-control">
                                        <option></option>
                                        @foreach ($venue as $vn)
                                            <option value={{ $vn->compvenue_id }}
                                                {{ $vn->compvenue_id == $event_festival->festival_venue ? 'selected' : '' }}>
                                                {{ $vn->venue_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="venue_room">Venue Room</label>
                                    <input type="text" class="form-control" id="venue_room" name="venue_room"
                                        placeholder="Venue Room" autocomplete="off"
                                        value="{{ $event_festival->venue_room }}">
                                </div>

                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $event_festival->is_active == true ? 'checked' : ' ' }} name="is_active"
                                                value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio"
                                                {{ $event_festival->is_active == false ? 'checked' : ' ' }}
                                                name="is_active" value="FALSE">No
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
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editEF()">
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

            $('select[name=festival_list]').select2({
                placeholder: 'Choose Festival',
                allowClear: true,
            })

            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('#festival_time').datetimepicker({
                format: 'HH:mm'
            });
        });

        var editEF = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=eventfestival_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_festival/" + recordID, formData, settings)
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
