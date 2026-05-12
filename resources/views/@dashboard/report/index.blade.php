@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('report.title') }}
@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <style>
        .row {
            padding-top: 30px;
        }

        .file-t {
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            border: 1px solid #EAEAEA;
            margin-bottom: 20px;
        }

        .file-t > img {
        }

        .file-t h6 {
            color: #313131;
            margin: 10px 0;
            font-weight: 600;
        }

        .file-t div {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .file-t div span {
        }

        .file-t div img {
        }
    </style>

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
                                           href="{{ route('report.index') }}">{{ trans('general.Reports') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Reports') }}</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">

        </div>
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">

        <!-- BEGIN: Directory & Files -->


        <div class="row ">

            <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                <div class="file-t">
                    <a href="{{ route('user.report') }}">
                        <img src="{{ assets_url('images/file1.svg') }}" alt="">
                        <h6>{{ trans('general.Users') }}</h6>
                        <div class="">
                            <span></span>
                            <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                <div class="file-t">
                    <a href="{{ route('subscription.report') }}">
                        <img src="{{ assets_url('images/file2.svg') }}" alt="">
                        <h6>{{trans('reports.Subscription')}}</h6>
                        <div class="">
                            <span></span>
                            <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                <div class="file-t">
                    <a href="{{ route('invoice.report') }}">
                        <img src="{{ assets_url('images/file3.svg') }}" alt="">
                        <h6>{{trans('reports.Invoice')}}</h6>
                        <div class="">
                            <span></span>
                            <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                        </div>
                    </a>
                </div>
            </div>

            @if(tenant('id') == null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('organization.report') }}">
                            <img src="{{ assets_url('images/file4.svg') }}" alt="">
                            <h6>{{trans('reports.Organization')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif

            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('attendances.report') }}">
                            <img src="{{ assets_url('images/file4.svg') }}" alt="">
                            <h6>{{trans('reports.Attendances')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif

            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('branch.report') }}">
                            <img src="{{ assets_url('images/file5.svg') }}" alt="">
                            <h6>{{trans('reports.Branch')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif
            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('group.report') }}">
                            <img src="{{ assets_url('images/file6.svg') }}" alt="">
                            <h6>{{ trans('reports.Group') }}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>

                </div>
            @endif
            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('entity.report') }}">
                            <img src="{{ assets_url('images/file7.svg') }}" alt="">
                            <h6>{{ trans('reports.Entity') }}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif

            <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                <div class="file-t">
                    <a href="{{ route('support.report') }}">
                        <img src="{{ assets_url('images/file3.svg') }}" alt="">
                        <h6>{{trans('reports.Support')}}</h6>
                        <div class="">
                            <span></span>
                            <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                        </div>
                    </a>
                </div>
            </div>
            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('notes.report') }}">
                            <img src="{{ assets_url('images/file2.svg') }}" alt="">
                            <h6>{{trans('reports.missionsReport')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif
            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('reports.missions.statistics') }}">
                            <img src="{{ assets_url('images/file2.svg') }}" alt="">
                            <h6>{{trans('reports.missionsStatistics')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif
            @if(tenant('id') != null)
                <div class="col-12 col-md-4 col-lg-3 col-xl-2">
                    <div class="file-t">
                        <a href="{{ route('reports.groups.statistics') }}">
                            <img src="{{ assets_url('images/file2.svg') }}" alt="">
                            <h6>{{trans('reports.groupStatistics')}}</h6>
                            <div class="">
                                <span></span>
                                <img src="{{ assets_url('images/arrow.svg') }}" alt="">
                            </div>
                        </a>
                    </div>
                </div>
            @endif

        </div>


        <div class="intro-y grid grid-cols-12 gap-3 sm:gap-6 mt-5">


            {{--            @if(tenant('id') != null)--}}
            {{--                <div class="intro-y col-span-6 sm:col-span-4 md:col-span-3 2xl:col-span-2">--}}
            {{--                    <div class="file box rounded-md px-5 pt-8 pb-5 px-3 sm:px-5 relative zoom-in">--}}

            {{--                        <a href="{{ route('productivity.report') }}"--}}
            {{--                           class="w-3/5 file__icon file__icon--empty-directory mx-auto">--}}

            {{--                        </a> <a href="" class="block font-medium mt-4 text-center truncate">Productivity Reports</a>--}}
            {{--                        <div class="text-slate-500 text-xs text-center mt-0.5"></div>--}}

            {{--                    </div>--}}
            {{--                </div>--}}
            {{--            @endif--}}


        </div>
        <!-- END: Directory & Files -->

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">

        </div>
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
