@extends('layout.backend')
@section('title', 'Ceremony Slide - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremony_slide') }}" style="color: black">Ceremony Slide</a>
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
                                            <option value={{ $cpt->competition_id }}>{{ $cpt->competition_fullname }}
                                                ({{ $cpt->competition_slug }})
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
                                    <label for="slidetype_list">Slide Type<span style="color:red;">*</span></label><br>
                                    <select name="slidetype_list" id="slidetype_list" class="form-control">
                                        <option></option>
                                        <option value="blank">Blank</option>
                                        <option value="speech">Speech</option>
                                        <option value="header_only">Header</option>
                                        <option value="two_line_templete">Special Performance</option>
                                        <option value="pop">Parade of Participants</option>
                                        <option value="performance">Performance</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="slide_order">Slide Order<span style="color:red;">*</span></label>
                                    <input type="number" class="form-control" id="slide_order" name="slide_order"
                                        placeholder="Slide Order" autocomplete="off" min="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" id="header">
                                    <label for="header_text">Header</label>
                                    <input type="text" class="form-control" id="header_text" name="header_text"
                                        placeholder="Header" autocomplete="off">
                                </div>
                                <div class="form-group" id="sub_header">
                                    <label for="performer_name">Sub Header<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="performer_name" name="performer_name"
                                        placeholder="Performer Name" autocomplete="off">
                                </div>
                                <div hidden id="speaker_info">
                                    <div class="form-group">
                                        <label for="speaker_text">Speaker Name<span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="speaker_text" name="speaker_text"
                                            placeholder="Speaker Name" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="speaker_position">Speaker Position<span
                                                style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="speaker_position"
                                            name="speaker_position" placeholder="Speaker Position" autocomplete="off">
                                    </div>
                                </div>

                                <div hidden id="pop">
                                    <div class="form-group">
                                        <label for="province_text">Province Name</label>
                                        <input type="text" class="form-control" id="province_text" name="province_text"
                                            placeholder="Province Name" autocomplete="off">
                                    </div>
                                </div>

                                <div hidden id="performance">
                                    <div class="form-group">
                                        <label for="choir_text">Choir Name</label>
                                        <input type="text" class="form-control" id="choir_text" name="choir_text"
                                            placeholder="Choir Name" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="choir_from_text">Choir From</label>
                                        <input type="text" class="form-control" id="choir_from_text"
                                            name="choir_from_text" placeholder="Choir From" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="choir_conductor_text">Choir Conductor</label>
                                        <input type="text" class="form-control" id="choir_conductor_text"
                                            name="choir_conductor_text" placeholder="Choir Conductor" autocomplete="off">
                                    </div>
                                </div>

                                <div hidden id="blank">
                                    <div class="form-group">
                                        <label for="image" class="control-label"> Image </label>
                                        <div class="col-12">
                                            <div id="previewImage">
                                                <img id="image_preview" src="" alt="Image"
                                                    style="width: 500px; height:200px;">
                                            </div>
                                        </div>
                                        <div class="col-12" style="margin-top:15px;">
                                            <input type="file" name="image_ceremony" id="image_ceremony"
                                                class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('ceremony_slide') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="createCS()">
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
            $('#sub_header').prop('hidden', true);
            $('#header').prop('hidden', true);
            $('#performance').prop('hidden', true);
            $('#blank').prop('hidden', true);
            $('#pop').prop('hidden', true);
            $('#speaker_info').prop('hidden', true);

            $('select[name=competition_list').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=schedule_list').select2({
                placeholder: 'Choose Schedule',
                allowClear: true,
            });

            $('select[name=slidetype_list').select2({
                placeholder: 'Choose Slide Type',
                allowClear: true,
            });

        });

        var createCS = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/ceremony_slide", formData, settings)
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

        $("#image_ceremony").change(function() {
            if ($("#image_ceremony").val() == '') {
                $('#previewImage').hide();
            } else {
                loadImage(this, 'image_preview');
                $('#previewImage').show();
            }
        }).trigger('change');

        var loadImage = function(input, target_id) {
            var _URL = window.URL || window.webkitURL;

            // var file, img;
            var file = input.files[0];
            if (file) {
                var img = new Image();
                img.src = _URL.createObjectURL(file);

                img.onload = function() {
                    /* show image */
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#' + target_id).attr('src', e.target.result);
                    };

                    reader.readAsDataURL(input.files[0]);
                };
            }
        };

        $('#slidetype_list').on('change', function() {
            const value = $(this).val();

            if (value == 'two_line_templete') {
                $('#sub_header').prop('hidden', false);
                $('#header').prop('hidden', false);
                $('#performance').prop('hidden', true);
                $('#blank').prop('hidden', true);
                $('#pop').prop('hidden', true);
                $('#speaker_info').prop('hidden', true);
            }

            if (value == 'header_only') {
                $('#sub_header').prop('hidden', true);
                $('#header').prop('hidden', false);
                $('#performance').prop('hidden', true);
                $('#blank').prop('hidden', true);
                $('#pop').prop('hidden', true);
                $('#speaker_info').prop('hidden', true);

            }
            if (value == 'performance') {
                $('#sub_header').prop('hidden', true);
                $('#performance').prop('hidden', false);
                $('#blank').prop('hidden', true);
                $('#pop').prop('hidden', true);
                $('#header').prop('hidden', true);
                $('#speaker_info').prop('hidden', true);
            }

            if (value == 'blank') {
                $('#sub_header').prop('hidden', true);
                $('#blank').prop('hidden', false);
                $('#performance').prop('hidden', true);
                $('#pop').prop('hidden', true);
                $('#header').prop('hidden', true);
                $('#speaker_info').prop('hidden', true);
            }

            if (value == 'pop') {
                $('#blank').prop('hidden', true);
                $('#performance').prop('hidden', true);
                $('#pop').prop('hidden', false);
                $('#header').prop('hidden', true);
                $('#speaker_info').prop('hidden', true);
                $('#sub_header').prop('hidden', true);

            }

            if (value == 'speech') {
                $('#blank').prop('hidden', true);
                $('#performance').prop('hidden', true);
                $('#pop').prop('hidden', true);
                $('#header').prop('hidden', false);
                $('#speaker_info').prop('hidden', false);
            }
        });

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
                            schedule.schedule_name + ' (' +
                            schedule.schedule_date + ')' +
                            '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
