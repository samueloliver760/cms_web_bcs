@extends('layout.backend')
@section('title', 'Ceremony Slide Song - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremonyslide_song') }}" style="color: black">Ceremony Slide Song</a>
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
                                            <option value={{ $cpt->competition_id }}> {{ $cpt->competition_slug }} -
                                                {{ $cpt->competition_fullname }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="schedule_list">Schedule Name<span style="color:red;">*</span></label><br>
                                    <select name="schedule_list" id="schedule_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="slide_list">Slides <span style="color:red;">*</span></label><br>
                                    <select name="slide_list" id="slide_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="song_title">Song Title<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="song_title" name="song_title"
                                        placeholder="Song Title" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="song_composer">Song Composer</label>
                                    <input type="text" class="form-control" id="song_composer" name="song_composer"
                                        placeholder="Song Composer" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="song_order">Song Order<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="song_order" name="song_order"
                                        placeholder="Song Order" autocomplete="off" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('ceremonyslide_song') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="ceremonySP()">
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
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=schedule_list').select2({
                placeholder: 'Choose Schedule',
                allowClear: true,
            });

            $('select[name=slide_list').select2({
                placeholder: 'Choose Slide',
                allowClear: true,
            });

        });

        var ceremonySP = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/ceremonyslide_song", formData, settings)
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
                                    text: error.response.status,
                                });
                                break;

                            default:
                                swal.fire({
                                    icon: 'error',
                                    title: "Error !",
                                    text: error.response.status,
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

            $('#schedule_list').empty();
            $('#schedule_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getEventScheduleForSlide/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#schedule_list').empty();
                    $('#schedule_list').append('<option value="">Select Schedule</option>');

                    $.each(response, function(index, schedule) {
                        $('#schedule_list').append(
                            '<option value="' + schedule.eventschedule_id + '">' +
                            schedule.schedule_name + ' - ' + schedule.schedule_desc + ' (' +
                            schedule.schedule_date + ')' +
                            '</option>'
                        );
                    });
                }
            });
        })

        $('#schedule_list').on('change', function() {
            let schedule_id = $('#schedule_list').val();

            $('#slide_list').empty();
            $('#slide_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getSlideForChoir/' + schedule_id,
                type: 'GET',
                success: function(response) {

                    $('#slide_list').empty();
                    $('#slide_list').append('<option value="">Select Slide</option>');

                    $.each(response, function(index, schedule) {
                        $('#slide_list').append(
                            '<option value="' + schedule.ceremony_slide_id + '">' +
                            schedule.choir_name +
                            '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
