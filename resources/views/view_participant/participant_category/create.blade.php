@extends('layout.backend')
@section('title', 'Participant Category - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('participant_category') }}" style="color: black">Participant Category</a>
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
                                    <label for="register_num">Register Number</label>
                                    <input type="text" class="form-control" id="register_num" name="register_num"
                                        placeholder="Register Number" autocomplete="off">
                                </div>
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
                                    <label for="comptype_list">Competition Type Name</label><span
                                        style="color:red;">*</span><br>
                                    <select name="comptype_list" id="comptype_list" class="form-control">
                                        <option></option>
                                        @foreach ($comptype as $ctp)
                                            <option value={{ $ctp->comptype_id }}>{{ $ctp->comtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="roundtype_list">Round Type Name</label><span style="color:red;">*</span><br>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control">
                                        <option></option>
                                        @foreach ($roundtype as $rdt)
                                            <option value={{ $rdt->roundtype_id }}>{{ $rdt->roundtype_name }}</option>
                                        @endforeach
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
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category_list">Category Name</label><br>
                                    <select name="category_list" id="category_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="perform_order">Perform Order</label>
                                    <input type="text" class="form-control" id="perform_order" name="perform_order"
                                        placeholder="Perform Order" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="schedule_list">Schedule</label><br>
                                    <select name="schedule_list" id="schedule_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>

                                <div hidden id="cond_list">
                                    <div class="form-group">
                                        <label for="conductor_list1">Conductor 1 Name</label><br>
                                        <select name="conductor_list1" id="conductor_list1" class="form-control"
                                            style="width: 380px;">
                                            <option></option>
                                            @foreach ($conductor1 as $cdc)
                                                <option value={{ $cdc->conductor_id }}>{{ $cdc->conductor_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="conductor_list2">Conductor 2 Name</label>
                                        <br>
                                        <select name="conductor_list2" id="conductor_list2" class="form-control"
                                            style="width: 380px;">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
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

                                <div class="form-group">
                                    <label for="is_complete">Is Complete ? </label><span style="color: red;">*</span>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_complete" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_complete" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_to_gp">Is Qualified to Grand Prix ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_gp" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_gp" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_to_ch">Is Qualified to Championship ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_ch" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_ch" value="FALSE">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_gp_winner">Is Grand Prix Winner ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_gp_winner" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_gp_winner" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('participant_category') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_parcat()">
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
            $('select[name=participant_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            });

            $('select[name=competition_list]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=comptype_list]').select2({
                placeholder: 'Choose Competition Type',
                allowClear: true,
            });

            $('select[name=roundtype_list]').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });

            $('select[name=category_list]').select2({
                placeholder: 'Choose Category',
                allowClear: true,
            });

            $('select[name=conductor_list1]').select2({
                placeholder: 'Choose Conductor 1',
                allowClear: true,
            });

            $('select[name=conductor_list2]').select2({
                placeholder: 'Choose Conductor 2',
                allowClear: true,
            });

            $('select[name=schedule_list]').select2({
                placeholder: 'Choose Schedule',
                allowClear: true,
            });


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

        $('#comptype_list').on('change', function() {
            const value = $(this).val();

            if (value != 'CT-0002') {
                $('#cond_list').prop('hidden', false);
            } else {
                $('#cond_list').prop('hidden', true);
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('choose_otherconductor');
            const changeRadio = document.getElementsByName('another_conductor')

            changeRadio.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.value === '1') {
                        passFiled.style.display = 'block';
                    } else {
                        passFiled.style.display = 'none';
                    }
                })
            })
        })

        var create_parcat = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/participant_category", formData, settings)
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

        $('#comptype_list').on('change', function() {
            let comptypeId = $('#comptype_list').val();

            $('#category_list').empty();
            $('#category_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getCategory/' + comptypeId,
                type: 'GET',
                success: function(response) {

                    $('#category_list').empty();
                    $('#category_list').append('<option value="">Select Category</option>');

                    $.each(response, function(index, category) {
                        $('#category_list').append(
                            `<option value="${category.category_id}">
                        ${category.category_name}
                    </option>`
                        );
                    });
                }
            });
        })

        $('#competition_list').on('change', function() {
            let competition_id = $('#competition_list').val();

            $('#schedule_list').empty();
            $('#schedule_list').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getEventSchedule/' + competition_id,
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

        $('#conductor_list1').on('change', function() {
            let conductor1_id = $('#conductor_list1').val();

            $('#conductor_list2').empty();
            $('#conductor_list2').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getConductor2List/' + conductor1_id,
                type: 'GET',
                success: function(response) {

                    $('#conductor_list2').empty();
                    $('#conductor_list2').append('<option value="">Select Conductor</option>');

                    $.each(response, function(index, conductor_list2) {
                        $('#conductor_list2').append(
                            `<option value="${conductor_list2.conductor_id}">
                        ${conductor_list2.conductor_name}
                    </option>`
                        );
                    });
                }
            });
        })
    </script>
@endsection
