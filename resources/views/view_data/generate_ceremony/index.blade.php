@extends('layout.backend')
@section('title', 'Ceremony')
@section('content')
    <div class="row row-cards-pf">
        <div class="row-cards-pf card-pf">
            <ol class="breadcrumb">
                <li>
                    <a href="{{ url('dashboard') }}" style="color: black">Dashboard</a>
                </li>
                <li>
                    <a href="{{ url('ceremony') }}" style="color: black">Ceremony</a>
                    </span>
                </li>
                <li class="active">
                    <strong>Ceremony List</strong>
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
                        Ceremony List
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
                                            <label for="filter_event">Event Name</label><span
                                                style="color:red;">*</span><br>
                                            <select name="filter_event" id="filter_event" class="form-control">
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
                                <table id="ceremonyTable" class="table  table-striped table-bordered table-hover"
                                    style="display: none;">
                                    <thead>
                                        <tr>
                                            <th>Competition Slug</th>
                                            <th>Event Name</th>
                                            <th>Slide Order</th>
                                            <th>Slide Content</th>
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

            $('select[name=filter_event]').select2({
                placeholder: 'Choose Event',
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
            $("#ceremonyTable").show();
            $('#generate_btn').prop('hidden', false);

            if (!table) {
                table = $("#ceremonyTable").DataTable({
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
                        [2, 'asc']
                    ],
                    dom: '<"top"l>rt<"bottom"ip><"clear">',
                    ajax: {
                        "url": "/datatable/ceremony",
                        "type": "POST",
                        data: function(d) {
                            d.filter_comp = $('#filter_competition').val();
                            d.filter_event = $('#filter_event').val();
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
                    }],
                    columns: [{
                        data: 'competition_slug',
                        name: 'competition_slug',
                    }, {
                        data: 'schedule_name',
                        name: 'schedule_name',
                    }, {
                        data: 'slide_order',
                        name: 'slide_order'
                    }, {
                        data: 'slide_content',
                        name: 'slide_content',
                        render: function(data, type, full, meta) {
                            if (full.slide_type == 'speech') {
                                return full.header + ' by ' + full.speaker_name + ' (' + full
                                    .speaker_position +
                                    ') ';
                            }

                            if (full.slide_type == 'blank') {
                                if (full.image_url) {
                                    return '<img src=' + full.image_url + ' width=200px;>';

                                } else {
                                    return 'Image TBA';
                                }
                            }

                            if (full.slide_type == 'performance') {
                                if (full.formatted_songs) {
                                    let songsArray = full.formatted_songs.split('||');
                                    let songsHtml = '';

                                    if (songsArray.length > 1) {
                                        songsHtml =
                                            '<ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 0;">';
                                        songsArray.forEach(function(song) {
                                            songsHtml += '<li>' + song + '</li>';
                                        });
                                        songsHtml += '</ol>';
                                    } else {
                                        songsHtml = songsArray[0];
                                    }

                                    return full.choir_name + '<br>' +
                                        'From: ' + (full.from || '-') + '<br>' +
                                        'Conducted by: ' + (full.conductor || '-') + '<br><br>' +
                                        'Song Program:<br>' + songsHtml;
                                } else {
                                    return 'Song TBA';
                                }

                            }

                            if (full.slide_type == 'header_only') {
                                return full.header;
                            }

                            if (full.slide_type == 'two_line_templete') {
                                return full.header + ' by ' + full.performer_name;
                            }

                            if (full.slide_type == 'pop') {
                                return full.province_name;
                            }

                        }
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
                $('#ceremonyTable').show();
                table.ajax.reload();
            }

        });

        $('#filter_competition').on('change', function() {
            let competition_id = $('#filter_competition').val();

            $('#filter_event').empty();
            $('#filter_event').append('<option value="">Loading...</option>');

            $.ajax({
                url: '/getCeremony/' + competition_id,
                type: 'GET',
                success: function(response) {

                    $('#filter_event').empty();
                    $('#filter_event').append('<option value="">Select Schedule</option>');

                    $.each(response, function(index, schedule) {
                        $('#filter_event').append(
                            '<option value="' + schedule.eventschedule_id + '">' +
                            schedule.schedule_name + ' (' +
                            schedule.schedule_date + ')' +
                            '</option>'
                        );
                    });
                }
            });
        })


        var _generateFile = function() {
            const competition = $('#filter_competition').val();
            const file = $('#file_dropdown').val();
            const img = $('#selected_base').val();

            const params = new URLSearchParams();

            if (competition) {
                params.append('filter_comp', competition);
            }

            params.append('file_dropdown', file);
            params.append('selected_base', img);

            const apiUrl = `/api/ceremony?${params.toString()}`;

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
