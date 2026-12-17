@extends('layout.backend')
@section('title', 'Score')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('score') }}" style="color: black">Score</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Score List</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row row-card-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-heading">
                    <h1>
                        <span class="pficon pficon-category"></span>
                        Score List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/score/create') }}" class="btn btn-default btn">
                                <i class="fa fa-plus-square"></i>&nbsp;&nbsp;&nbsp; Create New Data
                            </a>
                            <button class="btn btn-info" id="import_data" style="margin: 0px 10px;">
                                Import Data
                            </button>
                        </div>

                    </div>

                    <div class="row">
                        <p>&nbsp;</p>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <form id="filter_data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_competition">Competition Name</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_competition" id="filter_competition" class="form-control">
                                                <option></option>
                                                @foreach ($competition as $cpt)
                                                    <option value={{ $cpt->competition_id }}>
                                                        {{ $cpt->competition_slug }} - {{ $cpt->competition_fullname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_category">Category</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_category" id="filter_category" class="form-control">
                                                <option></option>
                                                @foreach ($category as $cgy)
                                                    <option value={{ $cgy->category_id }}>
                                                        {{ $cgy->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_comptype">Competition Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_comptype" id="filter_comptype" class="form-control">
                                                <option></option>
                                                @foreach ($comptype as $cty)
                                                    <option value={{ $cty->comptype_id }}>
                                                        {{ $cty->comtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_roundtype">Round Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_roundtype" id="filter_roundtype" class="form-control">
                                                <option></option>
                                                @foreach ($roundtype as $rty)
                                                    <option value={{ $rty->roundtype_id }}>
                                                        {{ $rty->roundtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_medal">Medal</label><span style="color:red;">*</span><br>
                                            <select name="filter_medal" id="filter_medal" class="form-control">
                                                <option></option>
                                                <option value="Gold">Gold Medal</option>
                                                <option value="Silver">Silver Medal</option>
                                                <option value="Bronze">Bronze Medal</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3"
                                        style="display: flex; text-align: left; margin: 20px 0px; gap: 20px;">
                                        <button type="submit" class="btn btn-success pull-right" id="btnSave">
                                            <i class="fa fa-check"></i>&nbsp;&nbsp;&nbsp;Apply Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row">
                        <p>&nbsp;</p>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="scoreTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Score ID</th>
                                            <th>Participant</th>
                                            <th>Competition Slug</th>
                                            <th>Register Number</th>
                                            <th>Category</th>
                                            <th>Competition Type</th>
                                            <th>Round Type</th>
                                            <th>Final Score</th>
                                            <th>Medal Name</th>
                                            <th>Is Winner of Category</th>
                                            <th>Is Champion of Category</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('select[name=filter_competition]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=filter_comptype]').select2({
                placeholder: 'Choose Competition Type',
                allowClear: true,
            });

            $('select[name=filter_roundtype]').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });

            $('select[name=filter_medal]').select2({
                placeholder: 'Choose Medal',
                allowClear: true,
            });

            $('select[name=filter_category]').select2({
                placeholder: 'Choose Category',
                allowClear: true,
            });
        });

        var table = $("#scoreTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [
                [50, 100, -1],
                [50, 100, "All"]
            ],
            pageLength: 50,
            order: [
                [3, 'asc'],
                [5, 'asc'],
                [8, 'asc'],
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/score",
                "type": "POST",
                data: function(d) {
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_roundtype = $('#filter_roundtype').val();
                    d.filter_comptype = $('#filter_comptype').val();
                    d.filter_category = $('#filter_category').val();
                    d.filter_medal = $('#filter_medal').val();
                },
                dataSrc: function(json) {
                    return json.data;
                },
                error: function(xhr, error, code) {
                    console.log('Datatable ajax error: ', error, code);
                }
            },
            columnDefs: [{
                targets: 0,
                className: 'vertical-align-middle dt-head-center dt-body-center table-view-pf-action'
            }, {
                targets: 1,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 11,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 12,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 13,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'score_id',
                name: 'score_id',
            }, {
                data: 'participant_name',
                name: 'participant_name',
            }, {
                data: 'competition_slug',
                name: 'competition_slug',
            }, {
                data: 'register_id',
                name: 'register_id',
            }, {
                data: 'category_name',
                name: 'category_name',
            }, {
                data: 'comtype_name',
                name: 'comtype_name',
            }, {
                data: 'roundtype_name',
                name: 'roundtype_name',
            }, {
                data: 'final_score',
                name: 'final_score',
            }, {
                data: 'medal_name',
                name: 'medal_name',
            }, {
                data: 'is_woc',
                name: 'is_woc',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else if (data == true) {
                        return '<span class="label label-success">Yes</span>';
                    } else {
                        return ' ';
                    }
                }
            }, {
                data: 'is_coc',
                name: 'is_coc',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else if (data == true)
                        return '<span class="label label-success">Yes</span>';
                    else {
                        return ' ';
                    }
                }
            }, {
                data: 'created_at',
                name: 'created_at',
            }, {
                data: 'updated_at',
                name: 'updated_at',
            }, ]
        });

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });


        var deleteScore = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteScore(me)
                }
            })
        };

        var _deleteScore = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/score/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#scoreTable').DataTable().ajax.reload(function() {
                            console.log('Reload completed');
                        }, false);



                    } else {
                        swal.fire({
                            icon: 'error',
                            title: "Error !",
                            text: response.data.message,
                            confirmButtonText: 'Ok'
                        });
                    }
                })

                .catch(function(error) {
                    console.log('Caught error:', error);
                    switch (error.response) {
                        case 422:
                            swal.fire({
                                title: "Error !",
                                text: 'Failed form validation. Please check your input.',
                                icon: "error"
                            });
                            break;
                        case 500:
                            swal.fire({
                                title: "Error !",
                                text: 'Something went wrong.',
                                icon: "error"
                            });
                            break;
                    }
                });
        }

        document.getElementById('import_data').addEventListener('click', function() {
            swal.fire({
                title: 'Download the templete first then submit your file to import data !',
                showConfirmButton: false,
                html: `
                <h3>Download templete here</h3>
                <a href="{{ route('scoredata_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('score.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_score_data" id="import_score_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_score">Import Data</button>
                </form>
        `,
                didOpen: () => {
                    const form = document.getElementById('importForm');
                    const submitBtn = document.getElementById('submit_import_province');

                    form.addEventListener('submit', function() {
                        submitBtn.disabled = true;
                        submitBtn.innerText = 'Uploading...';

                        swal.close();
                    });
                }
            });
        });
    </script>
@endsection
