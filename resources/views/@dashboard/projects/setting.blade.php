@extends('@dashboard._layouts.master')

@section('title')
    {{trans('project.title')}}
@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
@endsection

@section('head')
    <style>
        .table-container {
            display: flex;
            flex-wrap: nowrap;
            gap: 16px; /* Add some space between the tables */
        }

        .table-wrapper {
            flex: 1;
            min-width: 0; /* Ensure the table wrapper can shrink */
        }

        .table-wrapper h2 {
            text-align: center;
        }

        .table {
            width: 100%;
            table-layout: fixed; /* Ensure table columns fit within their container */
        }

        .task-table {
            width: 100%;
            border-collapse: collapse;
        }
        .task-table th, .task-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .task-table th {
            background-color: lightgrey;
            font-weight: bold;
        }
    </style>

@endsection


@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('project.index') }}">{{trans('project.title')}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.projects.search_form')

    </div>


    <div class="intro-y table-container">
        <div class="table-wrapper">
            <h2 class="text-lg font-bold mb-4">Holiday</h2>
            <div class="overflow-auto">
                <table class="table table-report">
                    <thead>
                    <tr>
                        <th style="background-color: lightgrey" class="whitespace-nowrap">Holidays</th>
                        <th style="background-color: lightgrey" class="whitespace-nowrap">Description [optional]</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>1-Jan-2022</td>
                        <td>New Year's Day</td>
                    </tr>
                    <tr>
                        <td>17-Jan-2022</td>
                        <td>Martin Luther King Jr. Day</td>
                    </tr>
                    <tr>
                        <td>21-Feb-2022</td>
                        <td>President's Day</td>
                    </tr>
                    <tr>
                        <td>30-May-2022</td>
                        <td>Memorial Day</td>
                    </tr>
                    <tr>
                        <td>04-Jul-2022</td>
                        <td>Independence Day</td>
                    </tr>
                    <tr>
                        <td>05-Sept-2022</td>
                        <td>Labor Day</td>
                    </tr>
                    <tr>
                        <td>24-Nov-2022</td>
                        <td>Thanksgiving</td>
                    </tr>
                    <tr>
                        <td>26-Dec-2022</td>
                        <td>Christmas Day</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="table-wrapper">
            <h2 class="text-lg font-bold mb-4">Work Days</h2>
            <div class="overflow-auto">
                <table class="table table-report">
                    <thead>
                    <tr>
                        <th style="background-color: lightgrey" class="whitespace-nowrap">Day</th>
                        <th style="background-color: lightgrey" class="whitespace-nowrap">Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Mon</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Tue</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Wed</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Thu</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Fri</td>
                        <td>Yes</td>
                    </tr>
                    <tr>
                        <td>Sat</td>
                        <td>No</td>
                    </tr>
                    <tr>
                        <td>Sun</td>
                        <td>No</td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>

    </div>



    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="task-table" id="task-table">
                <thead>
                <tr>
                    <th>Colors</th>
                    <th>Task Name</th>
                    <th>Departments</th>
                    <th>Carry Over to Next Year?</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="color-cell"></td>
                    <td>Demolition</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Soil Test</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Land Survey</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Hire Preliminary Engineering Consultancy firm</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Issue plot building regulations</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Conduct site survey</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Merge title deeds “if needed”</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Obtaining the electronic copy of the survey from the municipality platform.</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Authorizing the office through Baladi’s website to extract a survey decision + merge instruments</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Creating Project Financial Model</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying client segment</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying Project amenities</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying product mix</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying product weight</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Creating a project brief for Engineering Consultants</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying 3 Engineering Consultants</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Creating RFPs for Engineering Consultants</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Submitting proposal analysis to higher management for approvals</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Hiring an engineering consultant</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Authorizing the engineering company through Baladi website</td>
                    <td>Operations</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Receiving Initial Designs “To be discussed with Husien ”</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Completing design approvals</td>
                    <td>CEO</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Obtaining Building Permits</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Identifying 3 contractors</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Creating RFPs for Contractors</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Submitting proposal analysis to higher management for approvals</td>
                    <td>Procurement + Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Hiring Contractor</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Submitting Construction Schedual Time Sheet</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Completing WAFI requirements “off plan “</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Initializing marketing plan</td>
                    <td>Marketing</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Setting sales velocity</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Initializing sales plan and strategy</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Construction progress reporting</td>
                    <td>Development</td>
                    <td>Yes</td>
                </tr>
                <tr>
                    <td class="color-cell"></td>
                    <td>Sales progress and achievements reporting</td>
                    <td>Commercial</td>
                    <td>Yes</td>
                </tr>
                </tbody>
            </table>        </div>
    </div>
@endsection
@section('scripts')
    <script>
        function getRandomColor() {
            const letters = '0123456789ABCDEF';
            let color = '#';
            for (let i = 0; i < 6; i++) {
                color += letters[Math.floor(Math.random() * 16)];
            }
            return color;
        }

        document.querySelectorAll('.color-cell').forEach(cell => {
            cell.style.backgroundColor = getRandomColor();
        });
    </script>
@endsection
