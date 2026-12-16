@extends('layout.backend')
@section('title', 'Song - Edit')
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
                        <input type="hidden" name="song_id" value="{{ $song->song_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_name">Competition Name<span style="color:red;">*</span></label>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($competition as $ct)
                                            <option value={{ $ct->competition_id }}
                                                {{ $ct->competition_id == $competitionId->competition_id ? 'selected' : '' }}>
                                                {{ $ct->competition_slug }} - {{ $ct->competition_fullname }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="comptype_list">Competition Type Name<span
                                            style="color:red;">*</span></label>
                                    <select name="comptype_list" id="comptype_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($competition_type as $ct)
                                            <option value={{ $ct->comptype_id }}
                                                {{ $ct->comptype_id == $comptypeId->comptype_id ? 'selected' : '' }}>
                                                {{ $ct->comtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="roundtype_list">Round Type Name<span style="color:red;">*</span></label>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($roundtype as $rt)
                                            <option value={{ $rt->roundtype_id }}
                                                {{ $rt->roundtype_id == $roundtypeId->roundtype_id ? 'selected' : '' }}>
                                                {{ $rt->roundtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant Name</label><br>
                                    <select name="participant_list" id="participant_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($participant_data as $pd)
                                            <option value={{ $pd->parcat_id }}
                                                {{ $pd->parcat_id == $song->parcat_id ? 'selected' : '' }}>
                                                {{ $pd->participant_name }} ({{ $pd->register_id }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="song1_title">Song 1 Title</label>
                                    <input type="text" class="form-control" id="song1_title" name="song1_title"
                                        value="{{ $song->song1_title }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="song1_composer">Song 1 Composer</label>
                                    <input type="text" class="form-control" id="song1_composer" name="song1_composer"
                                        value="{{ $song->song1_composer }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="song2_title">Song 2 Title</label>
                                    <input type="text" class="form-control" id="song2_title" name="song2_title"
                                        value="{{ $song->song2_title }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="song2_composer">Song 2 Composer</label>
                                    <input type="text" class="form-control" id="song2_composer" name="song2_composer"
                                        value="{{ $song->song2_composer }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('song') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editSong()">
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
            $('select[name=parcat_list').select2({
                placeholder: 'Choose Participant List',
                allowClear: true,
            })
        });
        var editSong = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=song_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/song/" + recordID, formData, settings)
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
