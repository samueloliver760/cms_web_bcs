@extends('layout.backend')
@section('title', 'Event Schedule')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('event_schedule') }}" style="color: black">Event Schedule</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Event Schedule List</strong>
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
                        Event Schedule List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/event_schedule/create') }}" class="btn btn-default btn">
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
                                                        {{ $cpt->competition_fullname }} ({{ $cpt->competition_slug }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_type">Schedule Type</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_type" id="filter_type" class="form-control">
                                                <option></option>
                                                <option value="competition">Competition</option>
                                                <option value="ceremony">Ceremony</option>
                                                <option value="concert">Concert</option>
                                                <option value="conference">Conference</option>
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
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="scheduleTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Event Schedule ID</th>
                                            <th>Schedule Name</th>
                                            <th>Schedule Description</th>
                                            <th>Competition Slug</th>
                                            <th>Venue</th>
                                            <th>Room</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Schedule Type</th>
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
            $('select[name=filter_competition]').select2({
                placeholder: 'Choose Competition',
                allowClear: true,
            });

            $('select[name=filter_type]').select2({
                placeholder: 'Choose Schedule Type',
                allowClear: true,
            });
        });

        var table = $("#scheduleTable").DataTable({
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
                [4, 'asc'],
                [7, 'asc'],
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/schedule",
                "type": "POST",
                data: function(d) {
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_type = $('#filter_type').val();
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
                target: 9,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 10,
                className: 'vertical-align-middle dt-head-center dt-body-center'
            }, {
                targets: 11,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }, {
                targets: 12,
                className: 'vertical-align-middle dt-head-center dt-body-left'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'eventschedule_id',
                name: 'eventschedule_id',
            }, {
                data: 'schedule_name',
                name: 'schedule_name',
            }, {
                data: 'schedule_desc',
                name: 'schedule_desc',
            }, {
                data: 'competition_slug',
                name: 'competition_slug',
            }, {
                data: 'venue_name',
                name: 'venue_name',
            }, {
                data: 'venue_room',
                name: 'venue_room'
            }, {
                data: 'schedule_date',
                name: 'schedule_date',
            }, {
                data: 'time',
                name: null,
                render: function(data, type, full, meta) {
                    if (full.start_time && full.end_time) {
                        const start = moment(full.start_time, 'HH:mm:ss').format('HH:mm');
                        const end = moment(full.end_time, 'HH:mm:ss').format('HH:mm');

                        return `${start} - ${end}`;
                    } else {
                        return 'TBA'
                    }

                }
            }, {
                data: 'schedule_type',
                name: 'schedule_type',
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


        var deleteES = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteES(me)
                }
            })
        };

        var _deleteES = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/event_schedule/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#scheduleTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('eventschedule_data_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('eventschedule.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_eventschedule_data" id="import_eventschedule_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_eventschedule">Import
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
