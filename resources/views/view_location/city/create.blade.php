@extends('layout.backend')
@section('title', 'City - Create')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('city') }}" style="color: black">City</a>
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
                                    <label for="city_name">City Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="city_name" name="city_name"
                                        placeholder="City Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="country_list">Country Name</label><br>
                                    <select name="country_list" id="country_list" class="form-control">
                                        <option></option>
                                        @foreach ($country as $cou)
                                            <option value={{ $cou->country_id }}>{{ $cou->country_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="province_list">Province Name</label><br>
                                    <select name="province_list" id="province_list" class="form-control">
                                        <option></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="city_type">City Type</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="city_type" value="City">City
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="city_type" value="Regency">Regency
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('city') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="create_city()">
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
            $('select[name=country_list').select2({
                placeholder: 'Choose Country',
                allowClear: true,
            });

            $('select[name=province_list').select2({
                placeholder: 'Choose Province',
                allowClear: true,
            });

        });

        var create_city = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/city", formData, settings)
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

        $('#country_list').on('change', function() {
            let country_id = $('#country_list').val();

            $('#province_list').empty();
            $('#province_list').append('<option value="">Loading...</option>');

            console.log(country_id);

            $.ajax({
                url: '/getProvince/' + country_id,
                type: 'GET',
                success: function(response) {

                    $('#province_list').empty();
                    $('#province_list').append('<option value="">Select Province</option>');

                    $.each(response, function(index, provinces) {
                        $('#province_list').append(
                            '<option value="' + provinces.province_id + '">' +
                            provinces.province_name + '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
