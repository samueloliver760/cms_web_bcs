@extends('layout.backend')
@section('title', 'Score - Edit')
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
                        <input type="hidden" name="score_id" value="{{ $score->score_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        @foreach ($competition as $cpp)
                                            <option value={{ $cpp->competition_id }}>
                                                {{ $cpp->competition_slug }} -
                                                {{ $cpp->competition_fullname }}</option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label for="parcat_list">Participant Name<span style="color:red;">*</span></label><br>
                                    <select name="parcat_list" id="parcat_list" class="form-control">
                                        <option></option>
                                        @foreach ($participants as $pcp)
                                            <option value={{ $pcp->parcat_id }}
                                                {{ $pcp->parcat_id == $score->parcat_id ? 'selected' : '' }}>
                                                {{ $pcp->register_id }} - {{ $pcp->participant_name }}
                                                ({{ $pcp->roundtype_name }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="final_score">Final Score<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="final_score" name="final_score"
                                        value="{{ $score->final_score }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="medal_list">Medal<span style="color:red;">*</span></label>
                                    <select name="medal_list" id="medal_list" class="form-control">
                                        <option></option>
                                        @foreach ($medal as $mdl)
                                            <option value={{ $mdl->medal_id }}
                                                {{ $mdl->medal_id == $score->medal_id ? 'selected' : '' }}>
                                                {{ $mdl->medal_name }} ({{ $mdl->score_lower }} -
                                                {{ $mdl->score_higher }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="is_woc">Is Winner of Category ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $score->is_woc === true ? 'checked' : '' }}
                                                name="is_woc" value="TRUE">Yes
                                        </label>

                                        <label class="radio-inline">
                                            <input type="radio" {{ $score->is_woc === false ? 'checked' : '' }}
                                                name="is_woc" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                @if ($score->is_coc)
                                    <div class="form-group">
                                        <label for="is_coc">Is Champions of Category ? </label>
                                        <div>
                                            <label class="radio-inline">
                                                <input type="radio" {{ $score->is_coc === true ? 'checked' : '' }}
                                                    name="is_coc" value="TRUE">Yes
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" {{ $score->is_coc === false ? 'checked' : '' }}
                                                    name="is_coc" value="FALSE">No
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('score') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editScore()">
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
            $('select[name=medal_list').select2({
                placeholder: 'Choose Medal',
                allowClear: true,
            })

            $('select[name=parcat_list').select2({
                placeholder: 'Choose Participant Name',
                allowClear: true,
            })

            $('input[type="radio"]').on('click', function() {
                let radio = $(this);

                if (radio.data('waschecked')) {
                    radio.prop('checked', false);
                    radio.data('waschecked', false);
                } else {
                    $('input[name="' + radio.attr('name') + '"]').data('waschecked', false);
                    radio.data('waschecked', true);
                }
            });
        });

        var editScore = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=score_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/score/" + recordID, formData, settings)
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
