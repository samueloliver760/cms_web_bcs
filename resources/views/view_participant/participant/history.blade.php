@extends('layout.backend')
@section('title', 'Participant - History')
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
                    <strong>Participant History</strong>
                </li>
            </ol>
        </div>
    </div>

    <div class="row row-card-pf">
        <div class="col-xs-12">
            <div class="card-pf card-pf-accented card-pf-view">
                <div class="card-pf-body">
                    <h2>
                        <span class="pficon pficon-category"></span>
                        Competition Participation Recap
                    </h2>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <input type="hidden" id="participant_id" name="participant_id"
                                    value="{{ $participant->participant_id }}">
                                <table id="historyTable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Competition Slug</th>
                                            <th>Competition Type</th>
                                            <th>Round Type</th>
                                            <th>Category</th>
                                            <th>Conductor</th>
                                            <th>Song 1</th>
                                            <th>Song 2</th>
                                            <th>Final Score</th>
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <h2>
                        <span class="pficon pficon-category"></span>
                        Special Award Recap
                    </h2>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <input type="hidden" id="participant_id" name="participant_id"
                                    value="{{ $participant->participant_id }}">
                                <table id="SATable" class="table  table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Competition Slug</th>
                                            <th>Award Name</th>
                                            <th>Participant Name / Choir Member Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ url('participant') }}" class="btn btn-default">
                                <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;&nbsp;Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const participant_id = $('#participant_id').val();

        var table = $("#historyTable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            ordering: false,
            stateDuration: 5,
            lengthMenu: [
                [50, 100, 250, -1],
                [50, 100, 250, "All"]
            ],
            pageLength: 50,
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": `/datatable/participant/${participant_id}/history`,
                "type": "POST",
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
            }],
            columns: [{
                    data: 'competition_fullname',
                    name: 'competition_fullname',
                }, {
                    data: 'comtype_name',
                    name: 'comtype_name',
                }, {
                    data: 'roundtype_name',
                    name: 'roundtype_name',
                }, {
                    data: 'category_name',
                    name: 'category_name',
                }, {
                    data: 'conductor',
                    name: 'conductor',
                }, {
                    data: null,
                    name: 'song1',
                    render: function(data, type, full, meta) {
                        return data.song1_title + ' by ' + data.song1_composer
                    }
                }, {
                    data: null,
                    name: 'song2',
                    render: function(data, type, full, meta) {
                        if (data.song2_title && data.song2_composer) {
                            return data.song2_title + ' by ' + data.song2_composer
                        } else {
                            return ' '
                        }
                    }
                },
                {
                    data: 'final_score',
                    name: 'final_score',
                },
                {
                    data: null,
                    name: 'medal_name',
                    render: function(data, type, full, meta) {
                        if (data.is_woc == true && data.is_to_grandprix == true) {
                            return data.medal_name + ' (Winner of Category) - Qualified to Grand Prix ';
                        }
                        if (data.is_woc == true && data.is_to_championship == true) {
                            return data.medal_name + ' (Winner of Category) - Qualified to Championship ';
                        }
                        if (data.is_woc == true) {
                            return data.medal_name + ' (Winner of Category) ';
                        }

                        if (data.is_coc == true) {
                            return data.medal_name + ' (Champion of Category) ';
                        }

                        if (data.is_to_grandprix == true) {
                            return data.medal_name + ' - Qualified to Grand Prix';
                        }

                        if (data.is_gp_winner == true) {
                            return 'Winenr of ' + data.competition_slug + data.comtype_name
                        }

                        if (data.roundtype_id === "RT-0002" && data.is_gp_winner != true) {
                            return 'Finalist'
                        }

                        if (data.is_active == false) {
                            return 'Did Not Start (DNS)'
                        } else {
                            return data.medal_name;
                        }
                    }
                }
            ]
        });

        var table_sa = $("#SATable").DataTable({
            autoWidth: false,
            processing: true,
            serverSide: true,
            stateSave: true,
            ordering: false,
            stateDuration: 5,
            lengthMenu: [
                [50, 100, 250, -1],
                [50, 100, 250, "All"]
            ],
            pageLength: 50,
            dom: '<"top"l>rt<"bottom"ip><"clear">',
            ajax: {
                "url": `/datatable/participant/${participant_id}/specialaward`,
                "type": "POST",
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
            }],
            columns: [{
                data: 'competition_fullname',
                name: 'competition_fullname',
            }, {
                data: 'award_name',
                name: 'award_name',
            }, {
                data: 'sa_winner',
                name: 'sa_winner',
            }]
        });

        $("tfoot .datepicker").datepicker({
            language: 'id',
            autoclose: true,
            endDate: "0d",
            format: "yyyy-mm-dd",
            todayHighlight: true,
            weekStart: 1,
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
    </script>
@endsection
