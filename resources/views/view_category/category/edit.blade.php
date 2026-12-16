@extends('layout.backend')
@section('title', 'Category - Edit')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('home') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('category') }}" style="color: black">Category</a>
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
                        <input type="hidden" name="category_id" value="{{ $category->category_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category_name">Category Name<span style="color:red;">*</span></label>
                                    <input type="text" class="form-control" id="category_name" name="category_name"
                                        value="{{ $category->category_name }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="comptype_list">Competition Type
                                        <span style="color: red;">*</span></label> <br>
                                    <select name="comptype_list" id="comptype_list" class="form-control">
                                        <option></option>
                                        @foreach ($comptype as $cpt)
                                            <option value={{ $cpt->comptype_id }}
                                                {{ $cpt->comptype_id == $category->comptype_id ? 'selected' : '' }}>
                                                {{ $cpt->comtype_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="category_desc">Category Description</label>
                                    <textarea class="form-control" id="category_desc" name="category_desc" cols="10" rows="5">{{ $category->description }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="category_alt_desc">Categery Alternative Description</label>
                                    <textarea class="form-control" id="category_alt_desc" name="category_alt_desc" cols="10" rows="5">{{ $category->alternative_code }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="category_code">Category Code</label>
                                    <input type="text" class="form-control" id="category_code" name="category_code"
                                        value="{{ $category->category_code }}" autocomplete="off">
                                </div>

                                <div class="form-group">
                                    <label for="table_code">Table Code<span style="color: red;">*</span></label>
                                    <input type="text" class="form-control" id="table_code" name="table_code"
                                        value="{{ $category->table_code }}" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('category') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCategory()">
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
            $('select[name=comptype_list').select2({
                placeholder: 'Choose Competition Type',
                minimumResultsForSearch: -1, // hide search button
                allowClear: true,
            })
        });
        var editCategory = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=category_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/category/" + recordID, formData, settings)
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
