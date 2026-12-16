@extends('layout.backend')
@section('title', 'Participant Category - Edit')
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
                        <input type="hidden" name="parcat_id" value="{{ $participant_category->parcat_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="register_num">Register Number</label>
                                    <input type="text" class="form-control" id="register_num" name="register_num"
                                        placeholder="Register Number" autocomplete="off"
                                        value="{{ $participant_category->register_id }}">
                                </div>

                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label><span
                                        style="color:red;">*</span><br>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $cpt)
                                            <option value={{ $cpt->competition_id }}
                                                {{ $cpt->competition_id == $participant_category->competition_id ? 'selected' : '' }}>
                                                {{ $cpt->competition_slug }} - {{ $cpt->competition_fullname }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label for="comptype_list">Competition Type Name</label><br>
                                    <select name="comptype_list" id="comptype_list" class="form-control" disabled>
                                        <option value="{{ $comptype->comptype_id }}"> {{ $comptype->comtype_name }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="roundtype_list">Round Type Name</label><span style="color:red;">*</span><br>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control">
                                        <option></option>
                                        @foreach ($roundtype as $rdt)
                                            <option value={{ $rdt->roundtype_id }}
                                                {{ $rdt->roundtype_id == $participant_category->roundtype_id ? 'selected' : '' }}>
                                                {{ $rdt->roundtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant Name<span style="color:red;">*</span></label>
                                    <select name="participant_list" id="participant_list" class="form-control">
                                        <option></option>
                                        @foreach ($participant as $ptc)
                                            <option value={{ $ptc->participant_id }}
                                                {{ $ptc->participant_id == $participant_category->participant_id ? 'selected' : '' }}>
                                                {{ $ptc->participant_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category_list">Category Name</label><br>
                                    <select name="category_list" id="category_list" class="form-control">
                                        <option></option>
                                        @foreach ($category as $ctg)
                                            <option value={{ $ctg->category_id }}
                                                {{ $ctg->category_id == $participant_category->category_id ? 'selected' : '' }}>
                                                {{ $ctg->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="perform_order">Perform Order</label>
                                    <input type="text" class="form-control" id="perform_order" name="perform_order"
                                        placeholder="Perform Order" autocomplete="off"
                                        value="{{ $participant_category->perform_order }}">
                                </div>

                                <div class="form-group">
                                    <label for="schedule_list">Schedule </label><br>
                                    <select name="schedule_list" id="schedule_list" class="form-control">
                                        <option></option>
                                        @foreach ($event_schedule as $evs)
                                            <option value={{ $evs->eventschedule_id }}
                                                {{ $evs->eventschedule_id == $participant_category->schedule_id ? 'selected' : '' }}>
                                                [{{ $evs->competition_slug }}] {{ $evs->schedule_name }} -
                                                {{ $evs->schedule_desc }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if ($participant_category->comptype_id == 'CT-0001' || $participant_category->comptype_id == 'CT-0003')
                                    <div class="form-group">
                                        <label for="conductor_list1">Conductor 1 Name</label><br>
                                        <select name="conductor_list1" id="conductor_list1" class="form-control"
                                            style="width: 380px;">
                                            <option></option>
                                            @foreach ($conductor1 as $cdc)
                                                <option value={{ $cdc->conductor_id }}
                                                    {{ $cdc->conductor_id == $participant_category->conductor_id ? 'selected' : ' ' }}>
                                                    {{ $cdc->conductor_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="conductor_list2">Conductor 2 Name</label>
                                        <br>
                                        <select name="conductor_list2" id="conductor_list2" class="form-control"
                                            style="width: 380px;">
                                            <option></option>
                                            @foreach ($conductor2 as $cdc)
                                                <option value={{ $cdc->conductor_id }}
                                                    {{ $cdc->conductor_id == $participant_category->conductor_sub ? 'selected' : ' ' }}>
                                                    {{ $cdc->conductor_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <div class="form-group ">
                                    <label for="is_active">Is Active ? </label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE"
                                                {{ $participant_category->is_active == true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE"
                                                {{ $participant_category->is_active == false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_complete">Is Complete ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_complete" value="TRUE"
                                                {{ $participant_category->is_complete == true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_complete" value="FALSE"
                                                {{ $participant_category->is_complete == false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_to_gp">Is Qualified to Grand Prix ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_gp" value="TRUE"
                                                {{ $participant_category->is_to_grandprix === true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_gp" value="FALSE"
                                                {{ $participant_category->is_to_grandprix === false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_to_ch">Is Qualified to Championship ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_ch" value="TRUE"
                                                {{ $participant_category->is_to_championship === true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_to_ch" value="FALSE"
                                                {{ $participant_category->is_to_championship === false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="is_gp_winner">Is Grand Prix Winner ?</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_gp_winner" value="TRUE"
                                                {{ $participant_category->is_gp_winner === true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_gp_winner" value="FALSE"
                                                {{ $participant_category->is_gp_winner === false ? 'checked' : ' ' }}>No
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
                                    onclick="editPC()">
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
        var editPC = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=parcat_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/participant_category/" + recordID, formData, settings)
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
