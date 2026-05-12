@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('group.title') }}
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
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.GroupsStatistics') }}</h2>

    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.report.group.search_form')

    </div>

    <hr class="my-4"/>
    <div class="box-x">
        @can('download_report')
            @if(request('search') )
                <button class="btn btn-primary w- mr-2 mb-4" onclick="downloadExcel()">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         icon-name="file"
                         data-lucide="file" class="lucide lucide-file w-4 h-4 mr-2">
                        <path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>

                    {{trans('reports.Download Excel')}}
                </button>
            @endif

        @endcan
    </div>
    <br>
@if ( isset($data['missions']) && count($data['missions']))
    <h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.missionsReport') }}</h3>

    <div class="intro-y box col-span-12">
        <div class="overflow-auto">
            <table class="table">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

                </tr>
                </thead>
                <tbody>

                <tr>
                    <td class="whitespace-nowrap">
                        <h4 class="text-primary"><b>{{ $data['missions']['total'] }}</b></h4>
                    </td>
                    <td class="whitespace-nowrap">{{ $data['missions']['new']}}</td>
                    <td class="whitespace-nowrap">{{ $data['missions']['in_progress']}}</td>
                    <td class="whitespace-nowrap">{{ $data['missions']['completed']}}</td>
                    <td class="whitespace-nowrap">{{ $data['missions']['late']}}</td>


                </tr>
                </tbody>
            </table>
        </div>
    </div>


    <hr>

    <h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.productivityReport') }}</h3>

    <div class="intro-y box col-span-12">
        <div class="overflow-auto">
            <table class="table">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

                </tr>
                </thead>
                <tbody>

                <tr>
                    <td class="whitespace-nowrap">
                        <h4 class="text-primary"><b>{{ $data['productivity']['total'] }}</b></h4>
                    </td>
                    <td class="whitespace-nowrap">{{ $data['productivity']['new']}}</td>
                    <td class="whitespace-nowrap">{{ $data['productivity']['in_progress']}}</td>
                    <td class="whitespace-nowrap">{{ $data['productivity']['completed']}}</td>
                    <td class="whitespace-nowrap">{{ $data['productivity']['late']}}</td>


                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <hr>

    <h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.violationReport') }}</h3>

    <div class="intro-y box col-span-12">
        <div class="overflow-auto">
            <table class="table">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

                </tr>
                </thead>
                <tbody>

                <tr>
                    <td class="whitespace-nowrap">
                        <h4 class="text-primary"><b>{{ $data['violations']['total'] }}</b></h4>
                    </td>
                    <td class="whitespace-nowrap">{{ $data['violations']['new']}}</td>
                    <td class="whitespace-nowrap">{{ $data['violations']['in_progress']}}</td>
                    <td class="whitespace-nowrap">{{ $data['violations']['completed']}}</td>
                    <td class="whitespace-nowrap">{{ $data['violations']['late']}}</td>


                </tr>
                </tbody>
            </table>
        </div>
    </div><hr>

    <h3 class="text-lg font-medium mr-auto border-b border-gray-200 pb-5">{{ trans('reports.notesReport') }}</h3>

    <div class="intro-y box col-span-12">
        <div class="overflow-auto">
            <table class="table">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">{{ trans('reports.total') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.new') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.in_progress') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.completed') }}</th>
                    <th class="whitespace-nowrap">{{ trans('reports.late') }}</th>

                </tr>
                </thead>
                <tbody>

                <tr>
                    <td class="whitespace-nowrap">
                        <h4 class="text-primary"><b>{{ $data['notes']['total'] }}</b></h4>
                    </td>
                    <td class="whitespace-nowrap">{{ $data['notes']['new']}}</td>
                    <td class="whitespace-nowrap">{{ $data['notes']['in_progress']}}</td>
                    <td class="whitespace-nowrap">{{ $data['notes']['completed']}}</td>
                    <td class="whitespace-nowrap">{{ $data['notes']['late']}}</td>


                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif


@endsection

@section('scripts')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>


        function downloadExcel() {
            $("#loading_div").show();
            var $inputs = $('#filterSearch :input');

            var values = {};
            $inputs.each(function () {
                values[this.name] = $(this).val();
            });
            var url = '{{route('reports.groups.statistics.download')}}' + '?' + $.param(values);
            window.open(url, "_blank");
            $("#loading_div").hide();

        }

    </script>
@endsection
