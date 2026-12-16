<!DOCTYPE html>
<html lang="en" class="layout-pf layout-pf-fixed">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <link rel="icon"
        href="https://bcs-web-event.s3.ap-southeast-2.amazonaws.com/unpar_scholarship/logo_bcs_yhkafw.png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/@patternfly/patternfly/patternfly.css" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <style>
        .preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .preview-item {
            position: relative;
            width: 110px;
            height: 110px;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .remove-btn {
            position: absolute;
            top: 4px;
            right: 4px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            cursor: pointer;
            line-height: 1;
        }

        .backgroundBody {
            background-color: #f5f5f5;
        }

        html {
            height: 100%;
        }

        body {
            position: relative;
            padding-bottom: 6rem;
        }

        .btn-ml {
            margin-left: 10px;
        }

        .fc-col-header-cell {
            background-color: #f0f0f0;
            color: #333333;
            font-weight: bold;
        }

        .fc-col-header-cell-cushion {
            padding: 10px;
            font-size: 14px;
            color: black;
        }

        .fc .fc-col-header-cell-cushion {
            text-decoration: none;
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: .25rem;
            margin: 15px 0;
        }

        .card-header {
            padding: .75rem 1.25rem;
            margin-bottom: 0;
            background-color: rgba(0, 0, 0, .03);
            border-bottom: 1px solid rgba(0, 0, 0, .125);
            display: flex;
        }

        .card-header:first-child {
            border-radius: calc(.25rem - 1px) calc(.25rem - 1px) 0 0;
        }

        .card-body {
            flex: 1 1 auto;
            padding: 1.25rem;
        }

        .card-title {
            margin-bottom: .75rem;
        }

        h5 {
            font-size: 1.25rem;
        }

        p {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        .action {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 20px;

            a {
                border-radius: 3px;
                padding: 5px;
            }
        }

        .detail {
            span {
                margin-left: 10px;
                padding: 6px;
            }
        }


        a {
            color: white;
        }
    </style>
</head>

<body class="backgroundBody">
    <nav class="navbar navbar-pf-vertical">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle">
                <span class="sr-only"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a href="/" class="navbar-brand">
                <h2 style="margin-top: 4px; margin-bottom: 0px"><b>CMS Website Event BCS</b></h2>
            </a>
        </div>
        <nav class="collapse navbar-collapse">
            <ul class="nav navbar-nav navbar-right navbar-iconic" min-width: 450px;">
                <li class="dropdown">
                    <a class="dropdown-toggle nav-item-iconic" id="dropdownMenu2" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="true">
                        <span title="Username" class="pficon pficon-user"></span>
                        <span class="dropdown-title">
                            {{ Auth::user()->user_name }} - {{ Auth::user()->role->role_display }}
                        </span>
                    </a>
                </li>

                <li>
                    <a href="logout" class="nav-item-iconic d-flex align-items-center text-white">
                        <i class="fa fa-sign-out" aria-hidden="true" style="font-size: 15px;"></i>
                        <span class="ml-2" style="font-size: 15px;">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </nav>

    <div class="nav-pf-vertical nav-pf-vertical-with-sub-menus">
        @include('layout.sidebar')
    </div>

    <div class="container-fluid container-pf-nav-pf-vertical hide-nav-pf">
        @yield('content')
    </div>

    <script src="{{ asset('js/patternfly.js') }}"></script>
    <script src="https://jsdelivr.net"></script>
    <script>
        $(document).ready(function() {
            $().setupVerticalNavigation(true);
        });
    </script>

    @yield('script')
</body>

</html>
