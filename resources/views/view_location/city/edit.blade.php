@extends('layout.backend')
@section('title', 'City - Edit')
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
                        <input type="hidden" name="city_id" value="{{ $city->city_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city_name">City Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="city_name" name="city_name"
                                        placeholder="City Name" autocomplete="off" value="{{ $city->city_name }}">
                                </div>
                                <div class="form-group">
                                    <label for="country_list">Country Name</label><br>
                                    <select name="country_list" id="country_list" class="form-control" disabled>
                                        <option></option>
                                        @foreach ($country as $cou)
                                            <option value={{ $cou->country_id }}
                                                {{ $cou->country_id == $city->country_id ? 'selected' : '' }}>
                                                {{ $cou->country_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" id="province_classification"
                                    value="{{ $city->province_id != null ? '1' : '0' }}">
                                <div class="form-group" hidden id="edit_province">
                                    <label for="province_list">Province Name</label><br>
                                    <select name="province_list" id="province_list" class="form-control">
                                        <option></option>
                                        @foreach ($province as $pro)
                                            <option value={{ $pro->province_id }}
                                                {{ $pro->province_id == $city->province_id ? 'selected' : '' }}>
                                                {{ $pro->province_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="hidden" id="city_type_classification"
                                    value="{{ $city->city_type != '-' ? '1' : '0' }}">

                                <div class="form-group" id="edit_citytype" hidden>
                                    <label for="city_type">City Type</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $city->city_type == 'City' ? 'checked' : ' ' }}
                                                name="city_type" value="City">City
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" {{ $city->city_type == 'Regency' ? 'checked' : ' ' }}
                                                name="city_type" value="Regency">Regency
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
                                    onclick="editCity()">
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
            $('select[name=country_list').select2({
                placeholder: 'Choose Country',
                allowClear: true,
            })

            $('select[name=province_list]').select2({
                placeholder: 'Choose Province',
                allowClear: true,
            })
        });

        var editCity = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=city_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/city/" + recordID, formData, settings)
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

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('city_type_classification');
            const changeRadio = document.getElementById('edit_citytype')

            if (passFiled.value === '1') {
                changeRadio.hidden = false;
            } else {
                changeRadio.hidden = true;
            }
        })

        document.addEventListener('DOMContentLoaded', function() {
            const passFiled = document.getElementById('province_classification');
            const changeRadio = document.getElementById('edit_province')

            if (passFiled.value === '1') {
                changeRadio.hidden = false;
            } else {
                changeRadio.hidden = true;
            }
        })
    </script>
@endsection
