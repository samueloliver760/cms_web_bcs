@extends('layout.backend')
@section('title', 'Participant Category')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('participant_category') }}" style="color: black">Participant Category</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Participant Category List</strong>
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
                        Participant Category List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/participant_category/create') }}" class="btn btn-default btn">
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
                                            <label for="filter_register_id">Register Number</label><span
                                                style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="register_num" name="register_num"
                                                placeholder="Register Number" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_comptype">Competition Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_comptype" id="filter_comptype" class="form-control">
                                                <option></option>
                                                @foreach ($competition_type as $cty)
                                                    <option value={{ $cty->comptype_id }}>
                                                        {{ $cty->comtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_roundtype">Round Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_roundtype" id="filter_roundtype" class="form-control">
                                                <option></option>
                                                @foreach ($round_type as $rty)
                                                    <option value={{ $rty->roundtype_id }}>
                                                        {{ $rty->roundtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_participant">Participant Name</label><span
                                                style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="filter_participant"
                                                name="filter_participant" placeholder="Participant Name" autocomplete="off">
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_category">Category Name</label><br>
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
                                            <input type="checkbox" name="filter_active" id="filter_active">
                                            <label for="filter_active">Only show active participants</label><span
                                                style="color:red;">*</span><br>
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
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="parcatTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Parcat ID</th>
                                            <th>Competition Slug</th>
                                            <th>Register Id</th>
                                            <th>Participant Name</th>
                                            <th>Conductor</th>
                                            <th>Category</th>
                                            <th>Competition Type</th>
                                            <th>Schedule</th>
                                            <th>Is to Grand Prix</th>
                                            <th>Is to Championship</th>
                                            <th>Is Grand Prix Winner</th>
                                            <th>Is Active</th>
                                            <th>Is Complete</th>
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

            $('select[name=filter_roundtype]').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });

            $('select[name=filter_comptype]').select2({
                placeholder: 'Choose Competition Type',
                allowClear: true,
            });

            $('select[name=filter_category]').select2({
                placeholder: 'Choose Category',
                allowClear: true,
            });
        });

        var table = $("#parcatTable").DataTable({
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
                [2, 'asc'],
                [3, 'asc'],
                [4, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/participant_category",
                "type": "POST",
                data: function(d) {
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_participant = $('#filter_participant').val();
                    d.filter_registerid = $('#register_num').val();
                    d.filter_comptype = $('#filter_comptype').val();
                    d.filter_category = $('#filter_category').val();
                    d.filter_active = $('#filter_active').is(':checked') ? 1 : 0;
                    d.filter_roundtype = $('#filter_roundtype').val();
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
                targets: 2,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 3,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                targets: 11,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 12,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 13,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                targets: 14,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 15,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'parcat_id',
                name: 'parcat_id',
            }, {
                data: 'competition_slug',
                name: 'competition_slug',
            }, {
                data: 'register_id',
                name: 'register_id',
            }, {
                data: 'participant_name',
                name: 'participant_name'
            }, {
                data: '',
                name: 'conductor1',
                render: function(data, type, full, meta) {
                    if (full.conductor1 && full.conductor2) {
                        return full.conductor1 + '/' + full.conductor2
                    } else if (full.conductor2 == null) {
                        return full.conductor1
                    } else {
                        return ' '
                    }
                }
            }, {
                data: 'category_name',
                name: 'category_name',
            }, {
                data: null,
                name: 'comtype_name',
                render: function(data, type, full, meta) {
                    if (full.comtype_name && full.roundtype_name) {
                        return full.comtype_name + ' (' + full.roundtype_name + ')';
                    } else {
                        return ' ';
                    }
                }
            }, {
                data: null,
                name: 'schedule_name',
                render: function(data, type, full, meta) {
                    if (full.schedule_name && full.schedule_desc && full.schedule_date) {
                        return full.schedule_name + ' - ' + full.schedule_desc + ' (' + full
                            .schedule_date +
                            ') ';
                    } else {
                        return ' ';
                    }

                }
            }, {
                data: 'is_to_grandprix',
                name: 'is_to_grandprix',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else if (full.is_to_grandprix == null && full.is_active == false) {
                        return '<span class="label label-default">DNS</span>';

                    } else if (data == null && full.is_active === true) {
                        return '<span class="label label-warning">N/A</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'is_to_championship',
                name: 'is_to_championship',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else if (full.is_to_championship == null && full.is_active == false) {
                        return '<span class="label label-default">DNS</span>';

                    } else if (data == null && full.is_active === true) {
                        return '<span class="label label-warning">N/A</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'is_gp_winner',
                name: 'is_gp_winner',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else if (data == null && full.is_active === false) {
                        return '<span class="label label-default">DNS</span>';

                    } else if (data == null && full.is_active === true) {
                        return '<span class="label label-warning">N/A</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'is_active',
                name: 'is_active',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'is_complete',
                name: 'is_complete',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'created_at',
                name: 'created_at',
            }, {
                data: 'updated_at',
                name: 'updated_at',
            }]
        });

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });

        function deletePC(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deletePC(me)
                }
            })
        }

        function _deletePC(me) {
            var recordID = me.data('record-id');

            axios.delete("/participant_category/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#parcatTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('parcatdata_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('parcat.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_parcat_data" id="import_parcat_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_parcat">Import
                        Data</button>
                </form>
        `,
                didOpen: () => {
                    const form = document.getElementById('importForm');
                    const submitBtn = document.getElementById('submit_import_festival');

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
