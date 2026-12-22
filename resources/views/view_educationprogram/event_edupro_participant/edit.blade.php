@extends('layout.backend')
@section('title', 'Event Education Program Participant - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_edupro_participant') }}" style="color: black">Event Education Program
                        Participant</a>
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
                        <input type="hidden" name="edupropar_id" value="{{ $edupro_participant->edupropar_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option>
                                            {{ $competition->competition_slug }} -
                                            {{ $competition->competition_fullname }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="edupro_list">Education Program Name</label>
                                    <select name="edupro_list" id="edupro_list" class="form-control" disabled>
                                        <option>{{ $event_edupro->edupro_name }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participants</label><br>
                                    <select name="participant_list[]" id="participant_list" class="form-control" multiple>
                                        @foreach ($participants as $participant)
                                            <option value="{{ $participant->participant_id }}"
                                                {{ in_array($participant->participant_id, $edupro_participant->participant_id ?? []) ? 'selected' : '' }}>
                                                {{ $participant->participant_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="jury_list">Juries</label><br>
                                    <select name="jury_list[]" id="jury_list" class="form-control" multiple>
                                        @foreach ($juries as $jury)
                                            <option value="{{ $jury->jury_id }}"
                                                {{ in_array($jury->jury_id, $edupro_participant->jury_id ?? []) ? 'selected' : '' }}>
                                                {{ $jury->jury_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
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
            $('select[id=participant_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            })

            $('select[id=jury_list').select2({
                placeholder: 'Choose Jury',
                allowClear: true,
            });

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

            var recordID = $("input[name=edupropar_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_edupro_participant/" + recordID, formData, settings)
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
