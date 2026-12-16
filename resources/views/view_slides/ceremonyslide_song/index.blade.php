@extends('layout.backend')
@section('title', 'Ceremony Slide')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremonyslide_song') }}" style="color: black">Ceremony Slide</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Ceremony Slide Song List</strong>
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
                        Ceremony Slide Song List
                    </h1>
                </div>

                <div class="card-pf-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ url('/ceremonyslide_song/create') }}" class="btn btn-default btn">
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
                                        <div class="form-group">
                                            <label for="filter_schedule">Event Schedule</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_schedule" id="filter_schedule" class="form-control">
                                                <option></option>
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
                                <table id="ceremonySlideSongTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Action</th>
                                            <th>Ceremony Slide Song ID</th>
                                            <th>Event Name</th>
                                            <th>Choir Name</th>
                                            <th>Song Title</th>
                                            <th>Song Composer</th>
                                            <th>Song Order </th>
                                            <th>Change Order </th>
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

            $('select[name=filter_schedule]').select2({
                placeholder: 'Choose Schedule',
                allowClear: true,
            });
        });

        var table = $("#ceremonySlideSongTable").DataTable({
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
                [3, 'asc'],
                [6, 'asc']
            ],
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": "/datatable/ceremonyslide_song",
                "type": "POST",
                "data": function(d) {
                    d._token = "{{ csrf_token() }}";
                    d.filter_comp = $('#filter_competition').val();
                    d.filter_schedule = $('#filter_schedule').val();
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
                className: 'vertical-align-middle dt-head-center dt-body-center table-view-pf-action'
            }],
            columns: [{
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }, {
                data: 'ceremony_sp_id',
                name: 'ceremony_sp_id',
            }, {
                data: 'schedule_name',
                name: 'schedule_name',
                render: function(data, type, full, meta) {
                    return full.schedule_name + ' (' + full.competition_slug + ')';
                }
            }, {
                data: 'choir_name',
                name: 'choir_name',
                render: function(data, type, full, meta) {
                    if (full.conductor) {
                        return full.choir_name + '<br> ' + 'Conductor: ' + full.conductor;
                    } else {
                        return full.choir_name;
                    }
                }
            }, {
                data: 'song_title',
                name: 'song_title'
            }, {
                data: 'song_composer',
                name: 'song_composer',
            }, {
                data: 'song_order',
                name: 'song_order',
            }, {
                data: 'created_at',
                name: 'created_at'
            }, {
                data: 'updated_at',
                name: 'updated_at'
            }, {
                data: 'change_position',
                name: 'change_position',
                render: function(data, type, full, meta) {
                    return '<button class="btn btn-move btn-sm move-up" data-id="' + full
                        .ceremony_sp_id +
                        '" data-direction="up" style="margin: 10px 0px;">Move Up</button>' +
                        '<button class="btn btn-move btn-sm move-down" data-id="' + full
                        .ceremony_sp_id +
                        '" data-direction="down" style="margin: 10px 0px;">Move Down</button>';
                },
            }]
        });

        document.addEventListener('DOMContentLoaded', () => {
            const tbody = document.getElementById('ceremonySlideSongTable');

            if (tbody) {
                Sortable.create(tbody, {
                    animation: 150
                });
            } else {
                console.error("Element with ID 'sortable-body' was not found in the DOM.");
            }
        });


        $('#filter_data').on('submit', function(e) {
            e.preventDefault();
            table.ajax.reload();

        });

        var deleteCSP = function(me) {
            swal.fire({
                title: 'Are you sure want to delete this data ?',
                text: 'Action can not be restored !',
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _deleteCSP(me)
                }
            })
        };

        $(document).on('click', '.btn-move', function() {
            var slideId = $(this).data('id');
            var direction = $(this).data('direction');

            $.ajax({
                url: '/ceremony_sp/move-order',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    ceremony_sp_id: slideId,
                    direction: direction
                },
                success: function(response) {
                    console.log('Response dari server:', response); // Cek apa yang dikembalikan backend
                    if (response.status == 1) {
                        $('#ceremonySlideSongTable').DataTable().ajax.reload(null, false);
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

        var _deleteCSP = function(me) {
            var recordID = me.data('record-id');

            axios.delete("/ceremonyslide_song/" + recordID)
                .then(function(response) {
                    if (response.data.status == 1) {

                        swal.fire({
                            title: 'Success',
                            text: 'Selected data has been deleted !',
                            icon: "success",
                            confirmButtonText: 'Ok'
                        });



                        $('#ceremonySlideSongTable').DataTable().ajax.reload(function() {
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
                <a href="{{ route('ceremonyslide_song_data_download.template') }}" class="btn btn-primary"
                    id="downloadTemplete" style="margin: 0px 10px;">
                    Download Templete
                </a>
                <br>

                <h3>Import Data </h3>
                <form action="{{ route('ceremonyslide_song.import') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <input type="file" name="import_ceremonyslide_song_data"
                            id="import_ceremonyslide_song_data">
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit_import_ceremonyslide_song">Import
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

        $('#filter_competition').on('change', function() {
            let competition_id = $('#filter_competition').val();

            $('#filter_schedule').empty();
            $('#filter_schedule').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getEventScheduleForSlide/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#filter_schedule').empty();
                    $('#filter_schedule').append('<option value="">Select Schedule</option>');

                    $.each(response, function(index, schedule) {
                        $('#filter_schedule').append(
                            '<option value="' + schedule.eventschedule_id + '">' +
                            schedule.schedule_name + ' (' +
                            schedule.schedule_date + ')' +
                            '</option>'
                        );
                    });
                }
            });
        })
    </script>
@endsection
