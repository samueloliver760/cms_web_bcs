@extends('layout.backend')
@section('title', 'Medal - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('medal') }}" style="color: black">Medal</a>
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
                                    <label for="medal_name">Medal Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="medal_name" name="medal_name"
                                        placeholder="Medal Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="score_lower">Minimum Score<span id="tooltip_coordinate"
                                            class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"
                                            onclick="info()"></span><span style="color:red;"> * </span></label>
                                    <input type="number" step="0.10" class="form-control" id="score_lower"
                                        name="score_lower" placeholder="Minimum Score" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="score_higher">Maximum Score<span id="tooltip_coordinate"
                                            class="fa fa-info-circle icon-tooltip" style="margin-left: 5px;"
                                            onclick="info()"></span> <span style="color:red;">*</span></label>
                                    <input type="number" step="0.10" class="form-control" id="score_higher"
                                        name="score_higher" placeholder="Maximum Score" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="score_format">Score Format<span style="color:red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="score_format" value="40">40
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="score_format" value="100">100
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('medal') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_medal()">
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
        function info() {
            swal.fire({
                icon: "info",
                title: "Information",
                html: `
                <p>
                    The number must be in 2 decimal point ! <br>

                    Example: 30.00, 70.50
                </p>
            `,
                width: 600,
                confirmButtonText: 'Ok'
            });
        }

        var create_medal = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/medal", formData, settings)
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
