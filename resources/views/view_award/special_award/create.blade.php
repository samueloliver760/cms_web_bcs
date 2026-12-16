@extends('layout.backend')
@section('title', 'Special Award - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('special_award') }}" style="color: black">Special Award</a>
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
                                    <label for="award_list">Award Name<span style="color:red;">*</span></label>
                                    <select name="award_list" id="award_list" class="form-control">
                                        <option></option>
                                        @foreach ($award as $awd)
                                            <option value={{ $awd->award_id }}>{{ $awd->award_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="sa_winner">Choir Member Name<span id="tooltip_coordinate"
                                            class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"
                                            onclick="info1()"></span></label>
                                    <input type="text" class="form-control" id="sa_winner" name="sa_winner"
                                        placeholder="Choir Member Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="competition_list">Competition Name<span style="color:red;">*</span></label>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}>{{ $cpt->competition_slug }} -
                                                {{ $cpt->competition_fullname }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Solo / Choir Name <span id="tooltip_coordinate"
                                            class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"
                                            onclick="info2()"></span></label><br>
                                    <select name="participant_list" id="participant_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('special_award') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_sa()">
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
        function info1() {
            swal.fire({
                icon: "info",
                title: "Information",
                html: `
                <p>
                    Fill this part for a member of the choir participant which isn't in the participant list ! <br>

                    Example: A is a singer or musican from choir AB which was participated in BICF15, therefore type "A" in this part
                </p>
            `,
                width: 600,
                confirmButtonText: 'Ok'
            });
        }

        function info2() {
            swal.fire({
                icon: "info",
                title: "Information",
                html: `
                <p>
                    Fill this part if solo or choir participant is in the participant list ! <br>

                    Example: A is a singer or musican from choir AB which was participated in BICF15, therefore choose choir "AB" in the dropdown for this part
                </p>
            `,
                width: 600,
                confirmButtonText: 'Ok'
            });
        }

        $(document).ready(function() {
            $('select[name=award_list]').select2({
                placeholder: 'Choose Award',
                allowClear: true,
            });

            $('select[name=competition_list]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=participant_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            });
        });

        var create_sa = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/special_award", formData, settings)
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
                url: '/getParticipantSA/' + competition_id,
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
    </script>
@endsection
