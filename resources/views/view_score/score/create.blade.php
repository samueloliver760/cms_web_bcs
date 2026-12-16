@extends('layout.backend')
@section('title', 'Score - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('score') }}" style="color: black">Score</a>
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
                                    <label for="parcat_list">Participant Name<span style="color:red;">*</span></label><br>
                                    <select name="parcat_list" id="parcat_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="final_score">Final Score<span style="color:red;">*</span></label>
                                    <input type="number" step="0.10" class="form-control" id="final_score"
                                        name="final_score" placeholder="Final Score" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="score_format">Score Format</label>
                                    <select name="score_format" id="score_format" class="form-control">
                                        <option></option>
                                        <option value="40">40</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="medal_list">Medal Name<span style="color:red;">*</span></label>
                                    <select name="medal_list" id="medal_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="is_woc">Is Winner of Category ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_woc" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_woc" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_coc">Is Champion of Category ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_coc" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_coc" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('score') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_score()">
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

            $('select[name=parcat_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            });

            $('select[name=medal_list]').select2({
                placeholder: 'Choose Medal',
                allowClear: true,
            });

            $('select[name=score_format]').select2({
                placeholder: 'Choose Score Format',
                allowClear: true,
            });
        });

        var create_score = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/score", formData, settings)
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

            $('#parcat_list').empty();
            $('#parcat_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getParticipant/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#parcat_list').empty();
                    $('#parcat_list').append('<option value="">Select Participant</option>');

                    $.each(response, function(index, participant) {
                        $('#parcat_list').append(
                            '<option value="' + participant.parcat_id + '">' +
                            participant.register_id + ' - ' +
                            participant.participant_name + ' - ' + participant
                            .category_name + (participant.roundtype_id === 'RT-0003' ?
                                ' (Championship)' : ' (Competition Round)') + '</option>'
                        );
                    });
                }
            });
        })

        $('#score_format').on('change', function() {
            let scoreformat = $('#score_format').val();

            $('medal_list').empty();
            $('#medal_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getMedal/' + scoreformat,
                type: 'GET',
                success: function(response) {

                    $('#medal_list').empty();
                    $('#medal_list').append('<option value="">Select Participant</option>');

                    $.each(response, function(index, score) {
                        $('#medal_list').append(
                            '<option value="' + score.medal_id + '">' +
                            score.medal_name + ' (' + score.score_lower + '-' + score
                            .score_higher + ')' + '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
