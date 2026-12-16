@extends('layout.backend')
@section('title', 'User - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('user') }}" style="color: black">User</a>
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
                        <input type="hidden" name="user_id" value="{{ $user->user_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_name">User Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="user_name" name="user_name"
                                        placeholder="User Name" value="{{ $user->user_name }}" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="user_email">User Email<span style="color:red;">*</span></label>
                                    <input type="email" class="form-control" id="user_email" name="user_email"
                                        placeholder="User Email" value="{{ $user->user_email }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="role_list">Role Name</label><span style="color:red;">*</span><br>
                                    <select name="role_list" id="role_list" class="form-control">
                                        <option></option>
                                        @foreach ($role as $rl)
                                            <option value={{ $rl->role_id }}
                                                {{ $rl->role_id == $user->user_role_id ? 'selected' : '' }}>
                                                {{ $rl->role_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="is_suspended">Is Suspended</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_suspended" value="TRUE"
                                                {{ $user->user_is_suspended == true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_suspended" value="FALSE"
                                                {{ $user->user_is_suspended == false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE"
                                                {{ $user->user_is_active == true ? 'checked' : ' ' }}>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE"
                                                {{ $user->user_is_active == false ? 'checked' : ' ' }}>No
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="user_change_password">Change Password ?<span
                                            style="color: red;">*</span></label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_change_password" value="1">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="user_change_password" value="0">No
                                        </label>
                                    </div>
                                </div>

                                <div class="form-group" id="user_pass" hidden>
                                    <div class="form-group">
                                        <label for="user_password">Password<span style="color:red;">*</span></label>
                                        <input type="password" class="form-control" id="user_password" name="user_password"
                                            placeholder="Password" autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="user_password_confirm">Confirm Password<span
                                                style="color:red;">*</span></label>
                                        <input type="password" class="form-control" id="user_password_confirm"
                                            name="user_password_confirm" placeholder="Confirm Password" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('user') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editUser()">
                                    <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Submit Changes
                                </button>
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
            $('select[name=role_list]').select2({
                placeholder: 'Choose Role',
                allowClear: true,
            });
        })
        var editUser = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=user_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/user/" + recordID, formData, settings)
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
            const passFiled = document.getElementById('user_pass');
            const changeRadio = document.getElementsByName('user_change_password')

            changeRadio.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.value === '1') {
                        passFiled.style.display = 'block';
                    } else {
                        passFiled.style.display = 'none';
                    }
                })
            })
        });
    </script>
@endsection
