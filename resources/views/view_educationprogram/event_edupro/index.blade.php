@extends('layout.backend')
@section('title', 'Event Education Program')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_edupro') }}" style="color: black">Event Education Program</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Event Education Program List</strong>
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
                        Event Education Program List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/event_edupro/create') }}" class="btn btn-default btn">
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
                                            <label for="filter_competition">Competition Name</label><br>
                                            <select name="filter_competition" id="filter_competition" class="form-control">
                                                <option></option>
                                                @foreach ($competition as $cpt)
                                                    <option value={{ $cpt->competition_id }}>
                                                        {{ $cpt->competition_slug }} - {{ $cpt->competition_fullname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_edupro">Education Program Name</label><br>
                                            <select name="filter_edupro" id="filter_edupro" class="form-control">
                                                <option></option>
                                                @foreach ($edupro as $edp)
                                                    <option value={{ $edp->edupro_id }}>
                                                        {{ $edp->edupro_name }}
                                                    </option>
                                                @endforeach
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
                                <table id="eventeduproTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Event Edupro ID</th>
                                            <th>Competition Slug</th>
                                            <th>Education Program</th>
                                            <th>Description</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Venue</th>
                                            <th>Room</th>
                                            <th>Is Active</th>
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
            $('select[name=filter_edupro]').select2({
                placeholder: 'Choose Education Program',
                allowClear: true,
            });

            $('select[name=filter_competition]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });
        });

        var table = $("#eventeduproTable").DataTable({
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
                [2, 'asc'],
                [5, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/event_edupro",
                "type": "POST",
                data: function(d) {
                    d.filter_competition = $('#filter_competition').val();
                    d.filter_edupro = $('#filter_edupro').val();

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
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 9,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                targets: 10,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 11,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'evedupro_id',
                    name: 'evedupro_id',
                }, {
                    data: 'competition_slug',
                    name: 'competition_slug',
                }, {
                    data: 'edupro_name',
                    name: 'edupro_name',
                }, {
                    data: 'evedupro_desc',
                    name: 'evedupro_desc',
                }, {
                    data: 'edupro_date',
                    name: 'edupro_date',
                }, {
                    data: 'edupro_time',
                    name: 'edupro_time',
                }, {
                    data: 'venue_name',
                    name: 'venue_name',
                }, {
                    data: 'venue_room',
                    name: 'venue_room',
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
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                }, {
                    data: 'updated_at',
                    name: 'updated_at',
                }
            ]
        });

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });

        var deleteEEP = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteEEP(me)
                }
            })
        };

        var _deleteEEP = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/event_edupro/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#eventeduproTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('event_edupro_data_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('event_edupro.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_event_edupro_data" id="import_event_edupro_data">
                        <button type="submit" class="btn btn-primary" id="submit_import_event_edupro">Submit File</button>

                    </div>
                </form>
        `,
                didOpen: () => {
                    const form = document.getElementById('importForm');
                    const submitBtn = document.getElementById('submit_import_event_edupro');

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
