@extends('layout.backend')
@section('title', 'Song - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('song') }}" style="color: black">Song</a>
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
                        Create New Data
                    </h1>
                </div>
                <div class="card-pf-body">
                    <form id="main_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_name">Competition Name<span style="color:red;">*</span></label>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}>{{ $cpt->competition_slug }} -
                                                {{ $cpt->competition_fullname }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="comptype_list">Competition Type Name<span
                                            style="color:red;">*</span></label>
                                    <select name="comptype_list" id="comptype_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition_type as $ct)
                                            <option value={{ $ct->comptype_id }}>{{ $ct->comtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="roundtype_list">Round Type Name<span style="color:red;">*</span></label>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control">
                                        <option></option>
                                        @foreach ($roundtype as $rt)
                                            <option value={{ $rt->roundtype_id }}>{{ $rt->roundtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant Name<span
                                            style="color:red;">*</span></label><br>
                                    <select name="participant_list" id="participant_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="song1_title">Song 1 Title</label>
                                    <input type="text" class="form-control" id="song1_title" name="song1_title"
                                        autocomplete="off" placeholder="Song 1 Title">
                                </div>

                                <div class="form-group">
                                    <label for="song1_composer">Song 1 Composer</label>
                                    <input type="text" class="form-control" id="song1_composer" name="song1_composer"
                                        autocomplete="off" placeholder="Song 1 Composer">
                                </div>

                                <div class="form-group">
                                    <label for="song2_title">Song 2 Title</label>
                                    <input type="text" class="form-control" id="song2_title" name="song2_title"
                                        autocomplete="off" placeholder="Song 2 Title">
                                </div>

                                <div class="form-group">
                                    <label for="song2_composer">Song 2 Composer</label>
                                    <input type="text" class="form-control" id="song2_composer" name="song2_composer"
                                        autocomplete="off" placeholder="Song 2 Composer">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('song') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_song()">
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

            $('select[name=competition_list').select2({
                placeholder: 'Choose Competition List',
                allowClear: true,
            })

            $('select[name=roundtype_list]').select2({
                placeholder: 'Choose Round Type List',
                allowClear: true,
            })

            $('select[name=participant_list]').select2({
                placeholder: 'Choose Participant List',
                allowClear: true,
            })

            $('select[name=comptype_list]').select2({
                placeholder: 'Choose Competition Type List',
                allowClear: true,
            })
        });

        var create_song = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/song", formData, settings)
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

        $('#competition_list, #roundtype_list, #comptype_list').on('change', function() {
            let competition_id = $('#competition_list').val();
            let roundtype_id = $('#roundtype_list').val();
            let comptype_id = $('#comptype_list').val();

            $('#participant_list').empty();
            $('#participant_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getParticipantSong/' + competition_id + '/' + comptype_id + '/' + roundtype_id,
                type: 'GET',
                success: function(response) {

                    $('#participant_list').empty();
                    $('#participant_list').append('<option value="">Select Participant</option>');

                    $.each(response, function(index, participants) {
                        $('#participant_list').append(
                            '<option value="' + participants.parcat_id + '">' + participants
                            .register_id + ' - ' +
                            participants.participant_name +
                            '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
