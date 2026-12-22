@extends('layout.backend')
@section('title', 'Category Competition - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('category_competition') }}" style="color: black">Category Competition</a>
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
                                    <label for="roundtype_list">Round Type</label><br>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control">
                                        <option></option>
                                        @foreach ($roundtype as $rty)
                                            <option value={{ $rty->roundtype_id }}>{{ $rty->roundtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="category_list">Category</label><span style="color:red;">*</span><br>
                                    <select name="category_list[]" id="category_list" class="form-control" multiple>
                                        <option></option>
                                        @foreach ($category as $ctg)
                                            <option value={{ $ctg->category_id }}>{{ $ctg->category_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <a href="{{ url('category_competition') }}" class="btn btn-default">
                            <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                        </a>
                        <button type="button" class="btn btn-success pull-right" id="btnSave" onclick="createCC()">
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
        function info_popup() {
            swal.fire({
                icon: "info",
                title: "Information",
                html: `
                <p>
                    Table code used to difference the table of each category. <br>
                    
                    Format: <b>choir/open/solo</b>_<b>acronym of category</b>_<b>table</b>
                </p>
            `,
                width: 600,
                confirmButtonText: 'Ok'
            });
        }

        $(document).ready(function() {
            $('select[id=category_list').select2({
                placeholder: 'Choose Category',
                allowClear: true,
            });

            $('select[name=competition_list').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=roundtype_list').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });
        });

        var createCC = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/category_competition", formData, settings)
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
    </script>
@endsection
