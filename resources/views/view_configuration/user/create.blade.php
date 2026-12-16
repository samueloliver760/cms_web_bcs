@extends('layout.backend')
@section('title', 'User - Create')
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
                                    <label for="user_name">User Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="user_name" name="user_name"
                                        placeholder="User Name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="user_email">User Email<span style="color:red;">*</span></label>
                                    <input type="email" class="form-control" id="user_email" name="user_email"
                                        placeholder="User Email" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="role_list">Role Name</label><span style="color:red;">*</span><br>
                                    <select name="role_list" id="role_list" class="form-control">
                                        <option></option>
                                        @foreach ($role as $rl)
                                            <option value={{ $rl->role_id }}>
                                                {{ $rl->role_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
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
                                <div class="form-group">
                                    <label for="is_suspended">Is Suspended</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_suspended" value="TRUE">Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_suspended" value="FALSE" checked>No
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="is_active">Is Active</label>
                                    <div>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="TRUE" checked>Yes
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="is_active" value="FALSE">No
                                        </label>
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
                                    onclick="create_user()">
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
            $('select[name=role_list]').select2({
                placeholder: 'Choose Role',
                allowClear: true,
            });
        })

        var create_user = function() {
            $("#btnSave").prop('disabled', 'true');

            var formData = new FormData($("form#main_form")[0]);
            var settings = {
                header: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/user", formData, settings)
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
