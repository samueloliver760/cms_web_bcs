@extends('layout.backend')
@section('title', 'Category Competition - Edit')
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
                        <input type="hidden" name="cat_comp_id" value="{{ $catcomp->catcomp_id }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="competition_list">Competition Name</label>
                                    <select name="competition_list" id="competition_list" class="form-control" disabled>
                                        <option>{{ $comp->competition_slug }} - {{ $comp->competition_fullname }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="category_list">Category Name<span style="color:red;">*</span></label><br>
                                    <select name="category_list" id="category_list" class="form-control" disabled>
                                        <option>{{ $category->category_name }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="roundtype_list">Round Type</label><br>
                                    <select name="roundtype_list" id="roundtype_list" class="form-control" disabled>
                                        <option>{{ $roundtype->roundtype_name }}</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="awarding_order">Awarding Order</label>
                                    <input type="text" class="form-control" id="awarding_order" name="awarding_order"
                                        placeholder="Awarding Order" autocomplete="off"
                                        value="{{ $catcomp->awarding_order }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <a href="{{ url('category_competition') }}" class="btn btn-default">
                                    <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                                </a>
                                <button type="button" class="btn btn-success pull-right" id="btnSave"
                                    onclick="editCategoryComp()">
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
            $('select[name=category_list').select2({
                placeholder: 'Choose Category',
                allowClear: true,
            })

            $('select[name=roundtype_list').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            })

            $('select[name=competition_list').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            })

        });

        var editCategoryComp = function() {
            $("#btnSave").prop('disabled', 'true');

            var recordID = $("input[name=cat_comp_id]").val();

            var formData = new FormData($("form#main_form")[0]);
            formData.append('_method', 'PATCH');

            var settings = {
                headers: {
                    'content-type': 'multipart/form-data'
                }
            };

            axios.post("/category_competition/" + recordID, formData, settings)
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
