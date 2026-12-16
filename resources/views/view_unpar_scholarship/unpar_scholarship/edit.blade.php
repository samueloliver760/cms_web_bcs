@extends('layout.backend')
@section('title', 'Unpar Scholarship - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('unpar_scholar') }}" style="color: black">Unpar Scholarship</a>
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
                        <input type="hidden" name="scholarship_id" value="{{ $unpar_scholar->scholarship_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_name">Competition Name</label>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option>{{ $competition->competition_slug }} -
                                            {{ $competition->competition_fullname }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="participant_list">Participant<span style="color:red;">*</span></label>
                                    <select name="participant_list" id="participant_list" class="form-control">
                                        <option></option>
                                        @foreach ($participants as $ptc)
                                            <option value={{ $ptc->parcat_id }}
                                                {{ $ptc->parcat_id == $unpar_scholar->parcat_id ? 'selected' : '' }}>
                                                {{ $ptc->register_id }} -
                                                {{ $ptc->participant_name }} - {{ $ptc->category_name }}
                                                {{ $ptc->roundtype_id === 'RT-0003' ? ' (Championship)' : ' (Competition Round)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="value_list">Scholarship Value<span style="color:red;">*</span></label><br>
                                    <select name="value_list" id="value_list" class="form-control">
                                        <option></option>
                                        <option value="100"
                                            {{ $unpar_scholar->scholarship_value == 100 ? 'selected' : '' }}>100 %</option>
                                        <option value="50"
                                            {{ $unpar_scholar->scholarship_value == 50 ? 'selected' : '' }}>50 %</option>
                                        <option value="25"
                                            {{ $unpar_scholar->scholarship_value == 25 ? 'selected' : '' }}>25 %</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('unpar_scholar') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="editUS()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Submit Changes
                                </button>
                            </div>
                        </div>
                </div>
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
            })

            $('select[name=value_list]').select2({
                placeholder: 'Choose Value',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            })

            $('select[name=participant_list]').select2({
                placeholder: 'Choose Participant',
                allowClear: true,
            })
        });

        var editUS = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=scholarship_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/unpar_scholar/" + recordID, formData, settings)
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
