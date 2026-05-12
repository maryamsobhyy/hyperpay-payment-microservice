@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('employee.title') }}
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
                                           href="{{ route('employee.index') }}">{{ trans('general.Employees') }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">
            {{trans('general.show')}}
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <!-- BEGIN: Profile Menu -->
        <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col-reverse">
            <div class="intro-y box mt-5">

                <div class="p-5 border-t border-slate-200/60 dark:border-darkmode-400">
                    <a class="flex items-center text-primary font-medium" href=""> <i data-lucide="activity"
                                                                                      class="w-4 h-4 mr-2"></i> {{trans('general.Employees_Information')}}
                    </a>
                    <a class="flex items-center mt-5" href=""> {{trans('employee.Name')}} : <b
                            class="ml-3">{{$data['employee']->name}}</b></a>
                    <a class="flex items-center mt-5" href=""> {{trans('employee.Email')}} : <b class="ml-3">{{$data['employee']->email}}</b>
                    </a>
{{--                    <a class="flex items-center mt-5" href=""> {{trans('employee.Job')}} : <b class="ml-3">{{ getTrans($data['employee']->job_title->name  , lang() )}}</b>--}}
{{--                    </a>--}}
                    <a class="flex items-center mt-5" href=""> {{trans('employee.Type')}} : <b class="ml-3">{{$data['employee']->type}}</b>
                    </a>

                    <a class="flex items-center mt-5" href=""> {{trans('employee.phone')}} : <b
                            class="ml-3">{{$data['employee']->phone}} </b></a>

                    <div class=" items-center mt-5" >
                        <span class='d-block mb-2'> {{trans('employee.QRCode')}} :</span>
                        <div class="">

                            <img src=" {{"data:image/png;base64, ". $data['employee']->qr_code}}" alt="Qr Code" width="100" height="50">
                        </div>

</div>
                </div>

            </div>
        </div>
        <!-- END: Profile Menu -->
        <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
            <!-- BEGIN: Boxed Tab -->
            <div class="intro-y box mt-5">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{trans('employee.Show Tabs')}}
                    </h2>

                </div>
                <div id="boxed-tab" class="p-5">
                    <div class="preview">
                        <ul class="nav nav-boxed-tabs" role="tablist">
                            <li id="example-3-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2 active" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-3" type="button" role="tab"
                                        aria-controls="example-tab-3"
                                        aria-selected="true"> {{ trans('general.Groups') }}
                                </button>
                            </li>
                            <li id="example-4-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-4" type="button" role="tab"
                                        aria-controls="example-tab-4"
                                        aria-selected="false"> {{ trans('general.Missions') }}
                                </button>
                            </li>

                            <li id="example-5-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-5" type="button" role="tab"
                                        aria-controls="example-tab-5"
                                        aria-selected="false"> {{ trans('general.Statistics') }}
                                </button>
                            </li>

                        </ul>
                        <div class="tab-content mt-5">
                            <div id="example-tab-3" class="tab-pane leading-relaxed active" role="tabpanel"
                                 aria-labelledby="example-3-tab">

                                <div class="p-5">
                                    <table class="table table-report -mt-2">
                                        <thead>
                                        <tr>
                                            <th class="whitespace-nowrap">#</th>
                                            <th class="whitespace-nowrap">{{ trans('general.name') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('general.branch_name') }}</th>
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>--}}
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.title') }}</th>--}}
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>--}}

                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($data['employee']->employeesGroups()->latest()->paginate(5,['*'],',groups')  as $key => $group)

                                            <tr>
                                                <td class="whitespace-nowrap">{{ ++$key }}</td>

                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary">
                                                        <a href="{{route('group.show',[$group->uuid])}}">
                                                            <b>{{ $group->name }}</b></a></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary">

                                                            <b>{{ optional($group->branch)->name }}</b></h4>
                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <div
                                    class="pagination justify-content-center  pagination pagination-rounded justify-content-between mb-0"
                                    style="text-align: center">
                                    {{$data['employee']->employeesGroups()->latest()->paginate(5,['*'],',groups')->appends(request()->except('groups'))->links() }}
                                </div>
                            </div>
                            <div id="example-tab-4" class="tab-pane leading-relaxed" role="tabpanel"
                                 aria-labelledby="example-4-tab">
                                <div class="p-5">
                                    <table class="table table-report -mt-2">
                                        <thead>
                                        <tr>
                                            <th class="whitespace-nowrap">#</th>
                                            <th class="whitespace-nowrap">{{ trans('general.name') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('general.start_at') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('general.end_at') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('general.type') }}</th>
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>--}}
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.title') }}</th>--}}
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>--}}

                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($data['employee']->missions()->latest()->paginate(5,['*'],'mission') as $key => $mission)

                                            <tr>
                                                <td class="whitespace-nowrap">{{ ++$key }}</td>

                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary">
                                                        <a href="{{ route('mission.show', [$mission->uuid]) }}">
                                                            <b>{{ $mission->title }}</b></a></h4>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $mission->start_at }}</b></h4>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $mission->end_at }}</b></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $mission->main_type->name }}</b></h4>
                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <div
                                    class="pagination    pagination-rounded justify-content-betweeen mb-0"
                                    style="text-align: center">
                                    {{$data['employee']->missions()->latest()->paginate(5,['*'],'mission')->appends(request()->except('mission'))->links() }}
                                </div>
                            </div>
                            <!-- statistics -->

                            <div id="example-tab-5" class="tab-pane leading-relaxed" role="tabpanel"
                                 aria-labelledby="example-5-tab">
                                <div class="p-5">
                                    <div class="grid grid-cols-12 gap-6 mt-5">

                                        <!-- Notes -->
                                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                            <div class="report-box zoom-in">
                                                <div class="box p-5">
                                                    <div class="flex">
                                                        <div class="ml-auto">
                                                            <i data-lucide="credit-card" class="report-box__icon text-pending"></i>

                                                        </div>
                                                    </div>
                                                    <div class="text-3xl font-medium leading-8 mt-6">{{ $data['numberOfNotes']  }}</div>
                                                    <div
                                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Notes')}}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Missions -->

                                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                            <div class="report-box zoom-in">
                                                <div class="box p-5">
                                                    <div class="flex">
                                                        <div class="ml-auto">

                                                            <i data-lucide="monitor" class="report-box__icon text-warning"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-3xl font-medium leading-8 mt-6"> {{ $data['numberOfMissions']  }} </div>
                                                    <div
                                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Missions')}}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- productivity -->

                                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                            <div class="report-box zoom-in">
                                                <div class="box p-5">
                                                    <div class="flex">
                                                        <div class="ml-auto">
                                                            <i data-lucide="user" class="report-box__icon text-success"></i>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="text-3xl font-medium leading-8 mt-6"> {{ $data['numberOfProductivity']  }} </div>
                                                    <div
                                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Productivity')}}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- violations -->
                                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                            <div class="report-box zoom-in">
                                                <div class="box p-5">
                                                    <div class="flex">
                                                        <div class="ml-auto">
                                                            <i data-lucide="shopping-cart"
                                                               class="report-box__icon text-primary"></i>
                                                        </div>
                                                    </div>
                                                    <div class="text-3xl font-medium leading-8 mt-6"> {{ $data['numberOfViolations']  }} </div>
                                                    <div
                                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Violations')}}</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!-- END: Boxed Tab -->


            @endsection

            @section('scripts')
                <script>

                </script>
@endsection
