@extends('layout.backend')
@section('title', 'Non Competition - Create')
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
                                    <label for="festival_list">Festival Name<span style="color:red;">*</span></label>
                                    <select name="festival_list" id="festival_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant Name</label><span
                                        style="color:red;">*</span><br>
                                    <select name="participant_list" id="participant_list" class="form-control">
                                        <option></option>
                                        @foreach ($participant as $prt)
                                            <option value={{ $prt->participant_id }}>{{ $prt->participant_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="conductor_list">Conductor</label><br>
                                    <select name="conductor_list" id="conductor_list" class="form-control"
                                        style="width: 380px;">
                                        <option></option>
                                        @foreach ($conductor as $cdc)
                                            <option value={{ $cdc->conductor_id }}>{{ $cdc->conductor_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="order">Order<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Order" autocomplete="off" min="1">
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

                                <div class="form-group ">
                                    <label for="is_active">Is Active ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE" checked>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('non_compe') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createNC()">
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

            $('select[name=festival_list]').select2({
                placeholder: 'Choose Festival',
                allowClear: true,
            });

            $('select[name=participant_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            });

            $('select[name=conductor_list]').select2({
                placeholder: 'Choose Conductor',
                allowClear: true,
            });

        });

        var createNC = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/noncompe", formData, settings)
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

            $('#festival_list').empty();
            $('#festival_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getFestival/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#festival_list').empty();
                    $('#festival_list').append('<option value="">Select Festival</option>');

                    $.each(response, function(index, festival) {
                        $('#festival_list').append(
                            '<option value="' + festival.evfestival_id + '">' +
                            festival.evfestival_desc + '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
