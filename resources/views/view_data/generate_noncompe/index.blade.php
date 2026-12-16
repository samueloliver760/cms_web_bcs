@extends('layout.backend')
@section('title', 'Non Competition Slide')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('generate_noncompe') }}" style="color: black">Non Competition Slide</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Non Competition Slide List</strong>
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
                        Non Competition Slide List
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
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="filter_festival">Event Festival</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_festival" id="filter_festival" class="form-control">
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
                                <table id="NCSlideTable" class="table  table-striped table-bordered table-hover"
                                    style="display: none;">
                                    <thead>
                                        <tr>
                                            <th>Festival Name</th>
                                            <th>Festival Date</th>
                                            <th>Competition Slug</th>
                                            <th>Participant Name</th>
                                            <th>From</th>
                                            <th>Conductor</th>
                                            <th>Song 1 Title</th>
                                            <th>Song 1 Composer</th>
                                            <th>Song 2 Title</th>
                                            <th>Song 2 Composer</th>
                                            <th>Order</th>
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
        });

        var table = null;

        function loadTable() {
            $("#NCSlideTable").show();
            $('#generate_btn').prop('hidden', false);

            if (!table) {
                table = $("#NCSlideTable").DataTable({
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
                        [0, 'asc'],
                        [10, 'asc'],
                        [1, 'asc'],
                    ],
                    dom: '<"top"l>rt<"bottom"ip><"clear">',
                    ajax: {
                        "url": "/datatable/generate_noncompe",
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
                    }],
                    columns: [{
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
                        data: 'from',
                        name: 'from',
                    }, {
                        data: null,
                        name: 'conductor_name',
                        render: function(data, type, full, meta) {
                            if (full.conductor_id) {
                                return full.conductor_name;
                            } else {
                                return ' ';
                            }
                        }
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
                $('#NCSlideTable').show();
                table.ajax.reload();
            }

        });

        $('#filter_competition').on('change', function() {
            let competition_id = $('#filter_competition').val();

            console.log(competition_id);

            $('#filter_festival').empty();
            $('#filter_festival').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getEVFestival/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#filter_festival').empty();
                    $('#filter_festival').append('<option value="">Select Event Festival</option>');

                    $.each(response, function(index, festival) {
                        $('#filter_festival').append(
                            '<option value="' + festival.evfestival_id + '">' +
                            festival.evfestival_desc + ' - ' + festival.festival_date +
                            '</option>'
                        );
                    });
                }
            });
        })

        var _generateFile = function() {
            const competition = $('#filter_competition').val();
            const festival = $('#filter_festival').val();
            const file = $('#file_dropdown').val();
            const img = $('#selected_base').val();

            const params = new URLSearchParams();

            if (competition) {
                params.append('filter_comp', competition);
            }

            if (festival) {
                params.append('filter_festival', festival);
            }

            params.append('file_dropdown', file);
            params.append('selected_base', img);

            const apiUrl = `/api/noncompe_slide?${params.toString()}`;

            window.location.href = apiUrl;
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
                confirmButtonText: "Yes",
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    _generateFile();
                }
            });
        });
    </script>
@endsection
