@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('notes.notes_report') }}
@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
@endsection

@section('head')

@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('report.index') }}">{{ trans('general.Report') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.MissionsReport') }}</h2>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.report.notes.statistics.search-form')

    </div>

    <hr class="my-4"/>



    <div class="box-x">


        <div class="row">

            <div class="col-12 col-lg-6 mb-4">
                <div class="box-chart">

                    <div id="chart_div"></div>
                </div>

            </div>
            <div class="col-12 col-lg-6 mb-4">
                <div class="box-chart">

                    <div style="" id="chart_div_average"></div>
                </div>

            </div>
            <div class="col-12 col-lg-6 mb-4">
                <div class="box-chart">

                    <div id="myChartMissions" style="width:100%; max-width:600px; height:500px;"></div>
                </div>
            </div>
            <div class="col-12 col-lg-6 mb-4">
                <div class="box-chart">

                    <div id="myChartReviewMissions" style="width:100%; max-width:600px; height:500px;"></div>
                </div>
            </div>

        </div>
    </div>
    <br>

@endsection

@section('scripts')
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">

        // Load the Visualization API and the corechart package.
        google.charts.load('current', {'packages': ['corechart']});

        // Set a callback to run when the Google Visualization API is loaded.
        google.charts.setOnLoadCallback(drawChart);

        // Callback that creates and populates a data table,
        // instantiates the pie chart, passes in the data and
        // draws it.
        function drawChart() {

            // Create the data table.
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Topping');
            data.addColumn('number', 'Slices');
            data.addRows({!! $most_employees !!});

            // Set chart options
            var options = {
                'title': '{{trans('reports.Most 10 Employees Perform Missions')}}',
                'height': 500,
            };

            // Instantiate and draw our chart, passing in some options.
            var chart = new google.visualization.PieChart(document.getElementById('chart_div'));
            chart.draw(data, options);
        }
    </script>
    <script type="text/javascript">

        // Load the Visualization API and the corechart package.
        google.charts.load('current', {'packages': ['corechart']});

        // Set a callback to run when the Google Visualization API is loaded.
        google.charts.setOnLoadCallback(drawChart);

        // Callback that creates and populates a data table,
        // instantiates the pie chart, passes in the data and
        // draws it.
        function drawChart() {

            // Create the data table.

            // Create the data table.
            var data_average = new google.visualization.DataTable();
            data_average.addColumn('string', 'Topping');
            data_average.addColumn('number', 'Slices');
            data_average.addRows({!! $average_missions !!});
            // Create the data table.

            // Set chart options
            var options_average = {
                'title': '{{trans('reports.Average For Performable with Missions')}}',
                'height': 500,

            };


            // Instantiate and draw our chart, passing in some options.
            var average_chart = new google.visualization.PieChart(document.getElementById('chart_div_average'));
            average_chart.draw(data_average, options_average);
        }
    </script>



    <script>
        google.charts.load('current', {'packages': ['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable({!! $mission_statuses_average !!});

            var options = {
                title: '{{trans('reports.Missions by Status')}}',
            };

            var chart = new google.visualization.BarChart(document.getElementById('myChartMissions'));
            chart.draw(data, options);
        }
    </script>
    <script>
        google.charts.load('current', {'packages': ['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data_review = google.visualization.arrayToDataTable({!! $mission_review_statuses_average !!});

            var options_review = {
                title: '{{trans('reports.Missions by Review Status')}}',
            };

            var chart_review = new google.visualization.BarChart(document.getElementById('myChartReviewMissions'));
            chart_review.draw(data_review, options_review);
        }
    </script>

    <script>

        $("#search_type").on('change', function () {
            var search_type = $(this).val();
            $.ajax({
                url: '{{route('notes.report.search_type')}}',
                type: 'GET',
                data: {
                    search_type: search_type
                }, success: function (data) {
                    console.log(data.data);
                    $("#performable_id").html(data.data);
                    $("#performable_id").select2();
                }
            });
        });
        $("#main_type_id").on('change', function () {

            var main_type_id = $(this).val();
            $.ajax({
                url: '{{route('notes.report.get_sub_types_by_main_type')}}',
                type: 'GET',
                data: {
                    main_type_id: main_type_id
                }, success: function (data) {
                    console.log(data.data);
                    $("#sub_type_id").html(data.data);
                    $("#sub_type_id").select2();
                }
            });

        });

    </script>

@endsection

