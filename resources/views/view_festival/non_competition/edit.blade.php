@extends('layout.backend')
@section('title', 'Non Competition - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('noncompe') }}" style="color: black">Non Competition</a>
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
                        <input type="hidden" name="noncompe_id" value="{{ $noncompe->noncompe_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><br>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option>{{ $competition->competition_slug }} -
                                            {{ $competition->competition_fullname }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="festival_list">Festival Name</label>
                                    <select name="festival_list" id="festival_list" class="form-control" disabled>
                                        <option>{{ $festival->festival_name }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant Name</label><br>
                                    <select name="participant_list" id="participant_list" class="form-control" disabled>
                                        <option>{{ $participant->participant_name }}</option>
                                    </select>
                                </div>

                                @if ($noncompe->conductor_id)
                                    <div class="form-group">
                                        <label for="conductor_list">Conductor</label><br>
                                        <select name="conductor_list" id="conductor_list" class="form-control" disabled
                                            style="width: 380px;">
                                            <option>{{ $noncompe->conductor_id ? $conductor->conductor_name : ' ' }}
                                            </option>
                                        </select>
                                    </div>
                                @endif
                                <div class="form-group">
                                    <label for="order">Order<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Order" autocomplete="off" min="1"
                                        value="{{ $noncompe->order }}">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="song1_title">Song 1 Title</label>
                                    <input type="text" class="form-control" id="song1_title" name="song1_title"
                                        autocomplete="off" placeholder="Song 1 Title"
                                        value = "{{ $noncompe->song1_title }}">
                                </div>

                                <div class="form-group">
                                    <label for="song1_composer">Song 1 Composer</label>
                                    <input type="text" class="form-control" id="song1_composer" name="song1_composer"
                                        autocomplete="off" placeholder="Song 1 Composer"
                                        value="{{ $noncompe->song1_composer }}">
                                </div>

                                <div class="form-group">
                                    <label for="song2_title">Song 2 Title</label>
                                    <input type="text" class="form-control" id="song2_title" name="song2_title"
                                        autocomplete="off" placeholder="Song 2 Title" value="{{ $noncompe->song2_title }}">
                                </div>

                                <div class="form-group">
                                    <label for="song2_composer">Song 2 Composer</label>
                                    <input type="text" class="form-control" id="song2_composer" name="song2_composer"
                                        autocomplete="off" placeholder="Song 2 Composer"
                                        value="{{ $noncompe->song2_composer }}">
                                </div>

                                <div class="form-group ">
                                    <label for="is_active">Is Active ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE"
                                                {{ $noncompe->is_active == true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE"
                                                {{ $noncompe->is_active == false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('noncompe') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editNC()">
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
            $('select[name=city_list').select2({
                placeholder: 'Choose City',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            })
        });
        var editNC = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=noncompe_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/noncompe/" + recordID, formData, settings)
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
