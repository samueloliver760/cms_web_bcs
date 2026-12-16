@extends('layout.backend')
@section('title', 'Event Education Program - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_edupro') }}" style="color: black">Event Education Program</a>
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
                        <input type="hidden" name="evedupro_id" value="{{ $event_edupro->evedupro_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}
                                                {{ $cpt->competition_id == $event_edupro->competition_id ? 'selected' : '' }}>
                                                {{ $cpt->competition_fullname }}
                                                ({{ $cpt->competition_slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="edupro_list">Education Program Name</label>
                                    <select name="edupro_list" id="edupro_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($edupro as $edp)
                                            <option value={{ $edp->edupro_id }}
                                                {{ $edp->edupro_id == $event_edupro->edupro_id ? 'selected' : '' }}>
                                                {{ $edp->edupro_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="evedupro_desc">Education Program Description</label>
                                    <textarea class="form-control" id="evedupro_desc" name="evedupro_desc" cols="10" rows="5">{{ $event_edupro->evedupro_desc }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edupro_date">Education Program Date<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control datepicker" id="edupro_date"
                                        name="edupro_date" placeholder="Education Program Date" autocomplete="off"
                                        value="{{ date('d/m/Y', strtotime($event_edupro->edupro_date)) }}">
                                </div>

                                <div class="form-group">
                                    <label class="control-label">Schedule Time<span style="color:red;">*</span></label>
                                    <div class="input-group input-daterange">
                                        <input type="text" class="form-control timepic" id="edupro_time"
                                            name="edupro_time" placeholder="Time" style="text-align: left;"
                                            value="{{ $event_edupro->edupro_time }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="venue_list">Venue<span style="color:red;">*</span></label><br>
                                    <select name="venue_list" id="venue_list" class="form-control">
                                        <option></option>
                                        @foreach ($venue as $vn)
                                            <option value={{ $vn->compvenue_id }}
                                                {{ $vn->compvenue_id == $event_edupro->edupro_venue ? 'selected' : '' }}>
                                                {{ $vn->venue_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="venue_room">Venue Room</label>
                                    <input type="text" class="form-control" id="venue_room" name="venue_room"
                                        placeholder="Venue Room" autocomplete="off"
                                        value="{{ $event_edupro->venue_room }}">
                                </div>

                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $event_edupro->is_active == true ? 'checked' : ' ' }}
                                                name="is_active" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $event_edupro->is_active == false ? 'checked' : ' ' }}
                                                name="is_active" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('event_edupro') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editEEP()">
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

            $('select[name=edupro_list]').select2({
                placeholder: 'Choose Education Program',
                allowClear: true,
            })

            $('.datepicker').datepicker({
                format: 'dd/mm/yyyy',
                startDate: '0d'
            });

            $('#edupro_time').datetimepicker({
                format: 'HH:mm'
            });
        });

        var editEEP = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=evedupro_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_edupro/" + recordID, formData, settings)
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
