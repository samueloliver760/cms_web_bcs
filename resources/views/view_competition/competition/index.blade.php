@extends('layout.backend')
@section('title', 'Competition')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('competition') }}" style="color: black">Competition</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Competition List</strong>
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
                        Competition List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/competition/create') }}" class="btn btn-default btn">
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
                                            <input type="text" class="form-control" id="filter_competition"
                                                name="filter_competition" placeholder="Competition Name "
                                                autocomplete="off">
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_year">Competition Year</label>
                                            <input type="text" class="form-control datepicker-year" id="filter_year"
                                                name="filter_year" placeholder="Competition Year" autocomplete="off">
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
                                <table id="competitionTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Competition ID</th>
                                            <th>Competition Name</th>
                                            <th>Competition Slug</th>
                                            <th>Competition Year</th>
                                            <th>Competition Start</th>
                                            <th>Competition End</th>
                                            <th>Competition Website</th>
                                            <th>Is Active</th>
                                            <th>Is Finished</th>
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
            $('.datepicker-year').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true
            });

        });

        var table = $("#competitionTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [
                [10, 50, 75, -1],
                [10, 50, 75, "All"]
            ],
            pageLength: 10,
            order: [
                [5, 'asc'],
                [4, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/competition",
                "type": "POST",
                data: function(d) {
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_year = $('#filter_year').val();
                    d.filter_city = $('#filter_city').val();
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
                target: 6,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 7,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 8,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 11,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'competition_id',
                name: 'competition_id',
            }, {
                data: 'competition_fullname',
                name: 'competition_fullname',
            }, {
                data: 'competition_slug',
                name: 'competition_slug',
            }, {
                data: 'competition_year',
                name: 'competition_year',
            }, {
                data: 'competition_start',
                name: 'competition_start',
            }, {
                data: 'competition_end',
                name: 'competition_end'
            }, {
                data: 'competition_website',
                name: 'competition_website'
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
                data: 'is_finished',
                name: 'is_finished',
                render: function(data, type, full, meta) {
                    if (data == false) {
                        return '<span class="label label-danger">No</span>';
                    } else {
                        return '<span class="label label-success">Yes</span>';
                    }
                }
            }, {
                data: 'created_at',
                name: 'created_at'
            }, {
                data: 'updated_at',
                name: 'updated_at'
            }]
        });

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });

        var deleteComp = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteComp(me)
                }
            })
        };

        var _deleteComp = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/competition/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#competitionTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('competition_data_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('competition.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_competition_data" id="import_competition_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_competition">Import
                        Data</button>
                </form>
        `,
                didOpen: () => {
                    const form = document.getElementById('importForm');
                    const submitBtn = document.getElementById('submit_import_jury');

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
