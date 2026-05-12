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
        @include('@dashboard.report.notes.search-form')

    </div>

    <hr class="my-4"/>



    <div class="box-x">
        @can('download_report')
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
        @endcan
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="intro-x">
                    <div class="box px-5 py-3 mb-3 flex items-center zoom-in" style="border: 1px solid #d3d3d3;">

                        <div class="ml-4 mr-auto">
                            <div class="font-medium">{{trans('reports.Missions Percentage')}}</div>
                        </div>
                        <div class="text-success">{{$note_percentage}} %</div>
                    </div>
                </div>


            </div>


            <div class="col-12 col-lg-6">
                <div class="intro-x">
                    <div class="box px-5 py-3 mb-3 flex items-center zoom-in" style="border: 1px solid #d3d3d3;">

                        <div class="ml-4 mr-auto">
                            <div class="font-medium">{{trans('reports.Moderators Created Missions Percentage')}}</div>
                        </div>
                        <div class="text-success">{{$moderators_percentage}} %</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="intro-y box col-span-12">
        <div class="overflow-auto">

            <table class="table">
                <thead>
                <tr bgcolor="#d3d3d3">
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('mission.sub_type') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.performable_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.title') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.status') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.review_status') }}</th>
                    <th class="whitespace-nowrap">{{ trans('mission.created_at') }}</th>

                </tr>
                </thead>
                <tbody>

                @if(count($data) > 0)
                    @foreach($data as $key => $mission)
                        <tr>
                            <td class="whitespace-nowrap">#{{$mission->id ?? "" }}</td>
                            <td class="whitespace-nowrap">{{ getTrans($mission->sub_type->display_name,lang())}}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $mission->moderator->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">
                                    <b>{{ $mission->performable_id ? $mission->performable->name : trans('notes.notAssigned') }}</b>
                                </h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $mission->title}}</td>
                            <td class="whitespace-nowrap">{{ $mission->details}}</td>
                            <td class="whitespace-nowrap">{{ $mission->status_id ? getTrans($mission->status->status,lang()) : ''}}</td>
                            <td class="whitespace-nowrap">{{ $mission->review_status_id ? getTrans($mission->reviewStatus->status,lang()) : ''}}</td>
                            <td class="whitespace-nowrap">{{ $mission->created_at->format('Y-m-d')}}</td>

                        </tr>
                    @endforeach

                @endif
                </tbody>

            </table>
            {{--            <div class="p-5 text-center border-t border-gray-200>{{$data->links()}}</div>--}}
        </div>
    </div>

    <div class=" mt-4
            ">
        {{ $data->links() }}
    </div>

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
            var url = '{{route('notes.report.download')}}' + '?' + $.param(values);
            window.open(url, "_blank");
            $("#loading_div").hide();

        }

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

