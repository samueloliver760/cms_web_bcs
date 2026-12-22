@extends('layout.backend')
@section('title', 'Non Competition')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('noncompe') }}" style="color: black">Non Competition</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Non Competition List</strong>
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
                        Non Competition List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/noncompe/create') }}" class="btn btn-default btn">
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
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_festival">Festival Name</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_festival" id="filter_festival" class="form-control">
                                                <option></option>
                                                @foreach ($festival as $ftv)
                                                    <option value={{ $ftv->festival_id }}>
                                                        {{ $ftv->festival_name }}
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
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="nonCompeTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Non Competition ID</th>
                                            <th>Festival Name</th>
                                            <th>Festival Date</th>
                                            <th>Competition Slug</th>
                                            <th>Participant Name</th>
                                            <th>Song 1 Title</th>
                                            <th>Song 1 Composer</th>
                                            <th>Song 2 Title</th>
                                            <th>Song 2 Composer</th>
                                            <th>Order</th>
                                            <th>Is Active</th>
                                            <th>Created At</th>
                                            <th>Updated At</th>
                                            <th>Change Order</th>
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

            $('select[name=filter_festival]').select2({
                placeholder: 'Choose Festival',
                allowClear: true,

            });
        });

        var table = $("#nonCompeTable").DataTable({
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
                [4, 'asc'],
                [3, 'asc'],
                [10, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/noncompe",
                "type": "POST",
                data: function(d) {
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_festival = $('#filter_festival').val();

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
                target: 10,
                className: 'vertical-align-middle dt-head-center dt-body-left'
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
                data: 'noncompe_id',
                name: 'noncompe_id',
            }, {
                data: 'festival_name',
                name: 'festival_name',
            }, {
                data: 'festival_date',
                name: 'festival_date',
            }, {
                data: 'competition_slug',
                name: 'competition_slug',
            }, {
                data: 'participant_name',
                name: 'participant_name',
            }, {
                data: 'song1_title',
                name: 'song1_title',
            }, {
                data: 'song1_composer',
                name: 'song1_composer',
            }, {
                data: 'song2_title',
                name: 'song2_title',
            }, {
                data: 'song2_composer',
                name: 'song2_composer',
            }, {
                data: 'order',
                name: 'order',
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
            }, {
                data: 'change_position',
                name: 'change_position',
                render: function(data, type, full, meta) {
                    if (full.order) {
                        return '<button class="btn btn-move btn-sm move-up" data-id="' + full
                            .noncompe_id +
                            '" data-direction="up" style="margin: 10px 0px;">Move Up</button>' +
                            '<button class="btn btn-move btn-sm move-down" data-id="' + full
                            .noncompe_id +
                            '" data-direction="down" style="margin: 10px 0px;">Move Down</button>';
                    } else {
                        return '<button class="btn btn-move btn-sm move-up" data-id="' + full
                            .noncompe_id +
                            '" data-direction="add" style="margin: 10px 0px;">Add to Order</button>';
                    }

                },
            }]
        });

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });

        var deleteNC = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteNC(me)
                }
            })
        };

        var _deleteNC = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/noncompe/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#nonCompeTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('songdata_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('song.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_song_data" id="import_song_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_song">Import Data</button>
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

        document.getElementById('import_data').addEventListener('click', function() {
            swal.fire({
                title: 'Download the templete first then submit your file to import data !',
                showConfirmButton: false,
                html: `
                <h3>Download templete here</h3>
                <a href="{{ route('noncompe_data_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>

                <br>

                <h3>Import Data </h3>
                <form action="{{ route('noncompe.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_noncompe_data" id="import_noncompe_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_noncompe">Import
                        Data</button>
                </form>
        `,
                didOpen: () => {
                    const form = document.getElementById('importForm');
                    const submitBtn = document.getElementById('submit_import_noncompe');

                    form.addEventListener('submit', function() {
                        submitBtn.disabled = true;
                        submitBtn.innerText = 'Uploading...';

                        swal.close();
                    });
                }
            });
        });

        $(document).on('click', '.btn-move', function() {
            var slideId = $(this).data('id');
            var direction = $(this).data('direction');

            $.ajax({
                url: '/noncompe/move-order',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    noncompe_id: slideId,
                    direction: direction
                },
                success: function(response) {
                    console.log('Response dari server:', response); // Cek apa yang dikembalikan backend
                    if (response.status == 1) {
                        $('#nonCompeTable').DataTable().ajax.reload(null, false);
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    console.error('AJAX Error:', xhr.responseText);
                }
            });
        });
    </script>
@endsection
