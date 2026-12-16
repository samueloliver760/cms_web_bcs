@extends('layout.backend')
@section('title', 'Jury Competition - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('jury_competition') }}" style="color: black">Jury Competition</a>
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
                        <input type="hidden" name="jury_comp_id" value="{{ $jurycomp->jury_comp_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="jury_name">Jury Name<span style="color:red;">*</span></label>
                                    <select name="jury_list" id="jury_list" class="form-control">
                                        <option></option>
                                        @foreach ($jury as $jr)
                                            <option value={{ $jr->jury_id }}
                                                {{ $jr->jury_id == $jurycomp->jury_id ? 'selected' : '' }}>
                                                {{ $jr->jury_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="competition_list">Competition Name<span
                                            style="color:red;">*</span></label><br>
                                    <select name="competition_list" id="competition_list" class="form-control">
                                        <option></option>
                                        @foreach ($competition as $comp)
                                            <option value={{ $comp->competition_id }}
                                                {{ $comp->competition_id == $jurycomp->competition_id ? 'selected' : '' }}>
                                                {{ $comp->competition_fullname }}
                                                ({{ $comp->competition_slug }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="city_type">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $jurycomp->is_active == true ? 'checked' : ' ' }}
                                                name="is_active" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $jurycomp->is_active == false ? 'checked' : ' ' }}
                                                name="is_active" value="FALSE">No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('jury_competition') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editJuryComp()">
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
            $('select[name=jury_list').select2({
                placeholder: 'Choose Country',
                allowClear: true,
            })

            $('select[name=competition_list]').select2({
                placeholder: 'Choose Province',
                allowClear: true,
            })
        });

        var editJuryComp = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=jury_comp_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/jury_competition/" + recordID, formData, settings)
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
