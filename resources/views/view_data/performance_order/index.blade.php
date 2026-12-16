@extends('layout.backend')
@section('title', 'Performance Order')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('performance_order') }}" style="color: black">Performance Order</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Performance Order List</strong>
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
                        Performance Order List
                    </h1>
                </div>

                <div class="card-pf-body">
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
                                            <label for="filter_comptype">Competition Type</label><br>
                                            <select name="filter_comptype" id="filter_comptype" class="form-control">
                                                <option></option>
                                                <option value="Solo">Solo Singing Competition</option>
                                                <option value="Choir">Choir Competition</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="filter_roundtype">Round Type</label><br>
                                            <select name="filter_roundtype" id="filter_roundtype" class="form-control">
                                                <option></option>
                                                @foreach ($roundtype as $rty)
                                                    <option value={{ $rty->roundtype_id }}>
                                                        {{ $rty->roundtype_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_date">Date</label><br>
                                            <select name="filter_date" id="filter_date" class="form-control">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="filter_session">Session</label><br>
                                            <select name="filter_session" id="filter_session" class="form-control">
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
                                        <button class="btn btn-primary pull-right" id="btnGeneratePPT">
                                            Generate PPT
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table id="perorderTable" class="table  table-striped table-bordered table-hover"
                                    style="display: none;">
                                    <thead>
                                        <tr>
                                            <th>Competition Slug</th>
                                            <th>Participant Name</th>
                                            <th>Conductor</th>
                                            <th>From</th>
                                            <th>Category</th>
                                            <th>Competition Type</th>
                                            <th>Perform Order</th>
                                            <th>Song 1 Title</th>
                                            <th>Song 1 Composer</th>
                                            <th>Song 2 Title</th>
                                            <th>Song 2 Composer</th>
                                            <th>Change Position</th>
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

            $('select[name=filter_date]').select2({
                placeholder: 'Choose Competition Date',
                allowClear: true,
            });

            $('select[name=filter_roundtype]').select2({
                placeholder: 'Choose Round Type',
                allowClear: true,
            });

            $('select[name=filter_session]').select2({
                placeholder: 'Choose Session',
                allowClear: true,
            })

            $('select[name=selected_file]').select2({
                placeholder: 'Choose Templete',
                allowClear: true,
            });

            $('select[name=selected_base]').select2({
                placeholder: 'Choose Base',
                allowClear: true,
            });

            $('select[name=filter_comptype]').select2({
                placeholder: 'Choose Competition Type',
                allowClear: true,
            });
        });

        var table = null;

        function loadTable() {
            $('#perorderTable').show();
            $('#generate_btn').prop('hidden', false);

            if (!table) {
                table = $("#perorderTable").DataTable({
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
                        [6, 'asc'],
                    ],
                    dom: '<"top"l>rt<"bottom"ip><"clear">',
                    ajax: {
                        "url": "/datatable/performance_order",
                        "type": "POST",
                        data: function(d) {
                            d.filter_comp = $('#filter_competition').val();
                            d.filter_date = $('#filter_date').val();
                            d.filter_roundtype = $('#filter_roundtype').val();
                            d.filter_session = $('#filter_session').val();
                            d.filter_comptype = $('#filter_comptype').val();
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
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 1,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 2,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 3,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 4,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 5,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 6,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 7,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 8,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 9,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 10,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }, {
                        targets: 11,
                        className: 'vertical-align-middle dt-head-center dt-body-left'
                    }],
                    columns: [{
                        data: 'competition_slug',
                        name: 'competition_slug',
                    }, {
                        data: 'participant_name',
                        name: 'participant_name',
                    }, {
                        data: 'conductor',
                        name: 'conductor',
                    }, {
                        data: 'from',
                        name: 'from',
                    }, {
                        data: 'category_name',
                        name: 'category_name',
                    }, {
                        data: null,
                        name: 'comtype_name',
                        render: function(data, type, full, meta) {
                            if (full.comtype_name && full.roundtype_name) {
                                return full.comtype_name + ' (' + full.roundtype_name + ')'
                            } else {
                                return ' '
                            }
                        }
                    }, {
                        data: 'perform_order',
                        name: 'perform_order',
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
                        data: 'change_position',
                        name: 'change_position',
                        render: function(data, type, full, meta) {
                            if (full.perform_order) {
                                return '<button class="btn btn-move btn-sm move-up" data-id="' + full
                                    .parcat_id +
                                    '" data-direction="up" style="margin: 10px 0px;">Move Up</button>' +
                                    '<button class="btn btn-move btn-sm move-down" data-id="' + full
                                    .parcat_id +
                                    '" data-direction="down" style="margin: 10px 0px;">Move Down</button>';
                            } else {
                                return '<button class="btn btn-move btn-sm move-up" data-id="' + full
                                    .parcat_id +
                                    '" data-direction="add" style="margin: 10px 0px;">Add to Order</button>';
                            }

                        },
                    }]
                });
            } else {
                table.ajax.reload();
            }
        }

        $('#filter_data').on('submit', function(e) {
            e.preventDefault();

            if (!table) {
                loadTable();
            } else {
                $('#perorderTable').show();
                table.ajax.reload();
            }

        });

        $(document).on('click', '.btn-move', function() {
            var slideId = $(this).data('id');
            var direction = $(this).data('direction');

            $.ajax({
                url: '/performance_order/move-order',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    parcat_id: slideId,
                    direction: direction
                },
                success: function(response) {
                    console.log('Response dari server:', response);
                    if (response.status == 1) {
                        $('#perorderTable').DataTable().ajax.reload(null, false);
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

        var _generateFile = function() {
            const competition = $('#filter_competition').val();
            const round_type = $('#filter_roundtype').val();
            const session = $('#filter_session').val();
            const date = $('#filter_date').val();
            const file = $('#file_dropdown').val();
            const img = $('#selected_base').val();

            const params = new URLSearchParams();

            if (competition) {
                params.append('filter_comp', competition);
            }

            if (round_type) {
                params.append('filter_roundtype', round_type);
            }

            if (session) {
                params.append('filter_session', session);
            }

            if (date) {
                params.append('filter_date', date);
            }

            params.append('file_dropdown', file);
            params.append('selected_base', img);

            const apiUrl = `/api/performance_order?${params.toString()}`;

            window.location.href = apiUrl;
            swal.fire({
                title: 'Success',
                text: 'File is currently generated. Please wait a few minute !',
                icon: "success"

            })
        }

        document.getElementById('btnGeneratePPT').addEventListener('click', function() {
            swal.fire({
                title: 'Choose the templete and base screen below to continue !',
                html: `
                        <div class="form-group">
                            <label for="file_dropdown">Templete</label><span style="color:red;">*</span><br>
                            <select name="selected_file" id="file_dropdown" class="form-control">
                                <option value=""></option>

                                @foreach ($fileNames as $file)
                                    <option value="{{ $file }}">{{ $file }}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="file_dropdown">Base Screen</label><span
                                style="color:red;">*</span><br>
                            <select name="selected_base" id="selected_base" class="form-control">
                                <option value=""></option>

                                @foreach ($baseNames as $img)
                                    <option value="{{ $img }}">{{ $img }}</option>
                                @endforeach

                            </select>
                        </div>                
                
                
                `,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Submit",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _generateFile();
                }
            });
        });

        $('#filter_competition').on('change', function() {
            let competition_id = $('#filter_competition').val();

            $('#filter_session').empty();
            $('#filter_session').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getSession/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#filter_session').empty();
                    $('#filter_session').append('<option value="">Select Schedule</option>');

                    $.each(response, function(index, schedule) {
                        $('#filter_session').append(
                            '<option value="' + schedule.eventschedule_id + '">' +
                            schedule.schedule_name + ' - ' + schedule.schedule_desc +
                            '</option>'
                        );
                    });
                }
            });
        })

        $('#filter_competition').on('change', function() {
            let competition_id = $(this).val();

            $('#filter_date').empty();

            if (!competition_id) {
                $('#filter_date').append(
                    '<option value="">Select Schedule</option>'
                );
                return;
            }

            $('#filter_date').append(
                '<option value="">Loading...</option>'
            );

            $.ajax({
                url: '/getCompetitionDateInterval/' + competition_id,
                type: 'GET',

                success: function(response) {
                    $('#filter_date').empty().append(
                        '<option value="">Select Schedule</option>'
                    );

                    let startDate = new Date(
                        response[0].competition_start + 'T00:00:00'
                    );

                    let endDate = new Date(
                        response[0].competition_end + 'T00:00:00'
                    );

                    for (
                        let date = new Date(startDate); date <= endDate; date.setDate(date.getDate() +
                            1)
                    ) {
                        let year = date.getFullYear();
                        let monthNumber = String(
                            date.getMonth() + 1
                        ).padStart(2, '0');

                        let monthName = date.toLocaleString('en-GB', {
                            month: 'long'
                        });

                        let day = String(date.getDate()).padStart(2, '0');

                        let dateValue = `${year}-${monthNumber}-${day}`;
                        let dateLabel = `${day} ${monthName} ${year}`;

                        $('#filter_date').append(
                            $('<option>', {
                                value: dateValue,
                                text: dateLabel
                            })
                        );
                    }
                },

                error: function(xhr) {

                    $('#filter_date').empty().append(
                        '<option value="">Failed to load dates</option>'
                    );
                }
            });
        });
    </script>
@endsection
