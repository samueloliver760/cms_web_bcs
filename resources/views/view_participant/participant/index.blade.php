@extends('layout.backend')
@section('title', 'Participant')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('participant') }}" style="color: black">Participant</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Participant List</strong>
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
                        Participant List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/participant/create') }}" class="btn btn-default btn">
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
                                            <label for="filter_participant">Participant Name</label><span
                                                style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="filter_participant"
                                                name="filter_participant" placeholder="Participant Name" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_from">From</label><span style="color:red;">*</span><br>
                                            <input type="text" class="form-control" id="filter_from" name="filter_from"
                                                placeholder="From" autocomplete="off">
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
                                <table id="participantTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Participant ID</th>
                                            <th>Participant Name</th>
                                            <th>From</th>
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
        var table = $("#participantTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            stateDuration: 5,
            lengthMenu: [
                [50, 100, 250, -1],
                [50, 100, 250, "All"]
            ],
            pageLength: 50,
            order: [
                [2, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/participant",
                "type": "POST",
                data: function(d) {
                    d.filter_participant = $('#filter_participant').val();
                    d.filter_from = $('#filter_from').val();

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
                target: 4,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                target: 5,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'participant_id',
                name: 'participant_id',
            }, {
                data: 'participant_name',
                name: 'participant_name',
            }, {
                data: null,
                name: 'city_name',
                render: function(data, type, full, meta) {
                    if (full.city_name && full.province_name && full.country_name) {
                        return full.city_name + ', ' + full.province_name + ' - ' + full.country_name

                    } else if (full.province_name == null && full.country_name != null && full
                        .city_name != null) {
                        return full.city_name + ' - ' + full.country_name
                    } else if (full.province_name == null && full.country_name == null) {
                        return full.city_name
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

        var deleteParticipant = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteParticipant(me)
                }
            })
        };

        var _deleteParticipant = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/participant/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#participantTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('participantdata_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('participant.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_participant_data" id="import_participant_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_participant">Import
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
