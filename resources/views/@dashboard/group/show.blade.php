@extends('@dashboard._layouts.master')

@section('title') {{ trans('Groups.title') }} @endsection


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
                                           href="{{ route('group.index') }}">{{ trans('general.Group') }}</a></li>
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
                                 class="w-4 h-4 mr-2"></i> {{trans('general.Group_Information')}} </a>
                    <a class="flex items-center mt-5" href=""> Name : <b class="ml-3">{{$data['group']->name}}</b></a>
                    <a class="flex items-center mt-5" href=""> Details : <b class="ml-3">{{$data['group']->details}}</b>
                    </a>
                    <a class="flex items-center mt-5" href=""> Branch : <b
                            class="ml-3">{{$data['group']->branch->name}} </b></a>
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

                    </h2>

                </div>
                <div id="boxed-tab" class="p-5">
                    <div class="preview">
                        <ul class="nav nav-boxed-tabs" role="tablist">
                            <li id="example-3-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2 active" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-3" type="button" role="tab"
                                        aria-controls="example-tab-3" aria-selected="true"> {{ trans('general.moderators') }}
                                </button>
                            </li>
                            <li id="example-4-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-4" type="button" role="tab"
                                        aria-controls="example-tab-4" aria-selected="false"> {{ trans('general.employees') }}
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
                                            <th class="whitespace-nowrap">{{ trans('user.phone') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('user.email') }}</th>
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>--}}

                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($data['group']->moderators()->latest()->paginate(5,['*'],',moderator')  as $key => $moderator)

                                            <tr>
                                                <td class="whitespace-nowrap">{{ ++$key }}</td>

                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $moderator->name }}</b></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $moderator->phone }}</b></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $moderator->email }}</b></h4>
                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <div
                                    class="pagination justify-content-center  pagination pagination-rounded justify-content-between mb-0"
                                    style="text-align: center">
                                    {{$data['group']->moderators()->latest()->paginate(5,['*'],',moderator')->appends(request()->except('moderator'))->links() }}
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
                                            <th class="whitespace-nowrap">{{ trans('user.phone') }}</th>
                                            <th class="whitespace-nowrap">{{ trans('user.email') }}</th>
                                            {{--                                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>--}}

                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($data['group']->employees()->latest()->paginate(5,['*'],'employee') as $key => $employee)

                                            <tr>
                                                <td class="whitespace-nowrap">{{ ++$key }}</td>

                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $employee->name }}</b></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $employee->phone}}</b></h4>
                                                </td>
                                                <td class="whitespace-nowrap">
                                                    <h4 class="text-primary"><b>{{ $employee->email }}</b></h4>
                                                </td>

                                            </tr>

                                        @endforeach

                                        </tbody>
                                    </table>
                                </div>
                                <div
                                    class="pagination    pagination-rounded justify-content-betweeen mb-0"
                                    style="text-align: center">
                                    {{$data['group']->employees()->latest()->paginate(5,['*'],'employee')->appends(request()->except('employee'))->links() }}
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
