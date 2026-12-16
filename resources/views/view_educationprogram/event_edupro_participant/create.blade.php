@extends('layout.backend')
@section('title', 'Event Education Program Participant - Create')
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
                                    <label for="competition_list">Competition Name</label><span
                                        style="color:red;">*</span><br>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}>
                                                {{ $cpt->competition_slug }} - {{ $cpt->competition_fullname }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label for="edupro_list">Education Program</label><br>
                                    <select name="edupro_list" id="edupro_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant</label><br>
                                    <select name="participant_list[]" id="participant_list" class="form-control" multiple>
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="jury_list">Juries</label><br>
                                    <select name="jury_list[]" id="jury_list" class="form-control" multiple>
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('event_edupro_participant') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createCC()">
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
            $('select[id=competition_list').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[id=participant_list').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            });

            $('select[id=edupro_list').select2({
                placeholder: 'Choose Education Program',
                allowClear: true,
            });

            $('select[id=jury_list').select2({
                placeholder: 'Choose Jury',
                allowClear: true,
            });

        });

        var createCC = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/event_edupro_participant", formData, settings)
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

            $('#participant_list').empty();
            $('#participant_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getParticipantEduPro/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#participant_list').empty();
                    $('#participant_list').append('<option value="">Select Participant</option>');

                    $.each(response, function(index, participant) {
                        $('#participant_list').append(
                            '<option value="' + participant.participant_id + '">' +
                            participant.participant_name + '</option>'
                        );
                    });
                }
            });
        })

        $('#competition_list').on('change', function() {
            let competition_id = $('#competition_list').val();

            $('#jury_list').empty();
            $('#jury_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getJuryEduPro/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#jury_list').empty();
                    $('#jury_list').append('<option value="">Select Jury</option>');

                    $.each(response, function(index, juries) {
                        $('#jury_list').append(
                            '<option value="' + juries.jury_id + '">' +
                            juries.jury_name + '</option>'
                        );
                    });
                }
            });
        })

        $('#competition_list').on('change', function() {
            let competition_id = $('#competition_list').val();

            $('#edupro_list').empty();
            $('#edupro_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getEduPro/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#edupro_list').empty();
                    $('#edupro_list').append('<option value="">Select Education Program</option>');

                    $.each(response, function(index, edupro) {
                        const date = new Date(edupro.edupro_date);
                        const formatted_eduproDate = date.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric'
                        });

                        const formatted_eduproTime = new Date('1970-01-01T' + edupro
                                .edupro_time + 'Z')
                            .toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: false
                            });

                        $('#edupro_list').append(
                            '<option value="' + edupro.evedupro_id + '">' +
                            edupro.edupro_name + ' (' + formatted_eduproDate + ' ' +
                            edupro.edupro_time + ')' +
                            '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
