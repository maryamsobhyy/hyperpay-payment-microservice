@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('home.title') }}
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
            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">{{trans('master.dashboard')}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{trans('master.index')}}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 2xl:col-span-9">
            <div class="grid grid-cols-12 gap-6">
                <!-- BEGIN: General Report -->
                <div class="col-span-12 mt-8">
                    <div class="intro-y flex items-center h-10">
                        <h2 class="text-lg font-medium truncate mr-5">
                            <a href="{{route('report.index')}}" target="_blank"> {{trans('dashboard.General_Report')}}</a>
                        </h2>
                        <a href="" class="ml-auto flex items-center text-primary"> <i data-lucide="refresh-ccw"
                                                                                      class="w-4 h-4 mr-3"></i>{{trans('dashboard.Refresh')}}
                        </a>
                    </div>
                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                            <div class="report-box zoom-in">
                                <div class="box p-5">
                                    <div class="flex">

                                        <div class="ml-auto">

                                            <i data-lucide="shopping-cart" class="report-box__icon text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_organization}}</div>
                                    <div
                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Organizations')}}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                            <div class="report-box zoom-in">
                                <div class="box p-5">
                                    <div class="flex">

                                        <div class="ml-auto">

                                            <i data-lucide="credit-card" class="report-box__icon text-pending"></i>
                                        </div>
                                    </div>
                                    <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_subscription}}</div>
                                    <div
                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Subscriptions')}}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                            <div class="report-box zoom-in">
                                <div class="box p-5">
                                    <div class="flex">

                                        <div class="ml-auto">
                                            <i data-lucide="monitor" class="report-box__icon text-warning"></i>
                                        </div>
                                    </div>
                                    <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_invoice}}</div>
                                    <div
                                        class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Invoices')}}</div>
                                </div>
                            </div>
                        </div>
                        @if(tenant('id') != null)
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="user" class="report-box__icon text-success"></i>

                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_moderator}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Moderators')}}</div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">

                                            <div class="ml-auto">
                                                <i data-lucide="user" class="report-box__icon text-success"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_package}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Packages')}}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>


                    @if(tenant('id') != null)
                        <div class="grid grid-cols-12 gap-6 mt-5">
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="shopping-cart"
                                                   class="report-box__icon text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_employee}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Employees')}}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="credit-card" class="report-box__icon text-pending"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_branch}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Branches')}}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="monitor" class="report-box__icon text-warning"></i>

                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_entities}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Entities')}}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="user" class="report-box__icon text-success"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_groups}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Groups')}}</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    @endif
                    @if(tenant('id') != null)
                        <div class="grid grid-cols-12 gap-6 mt-5">


                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="credit-card" class="report-box__icon text-pending"></i>

                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_notes}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Notes')}}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">

                                                <i data-lucide="monitor" class="report-box__icon text-warning"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_missions}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Missions')}}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="user" class="report-box__icon text-success"></i>
                                            </div>
                                        </div>
                                        <div
                                            class="text-3xl font-medium leading-8 mt-6">{{$number_of_productivity}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Productivity')}}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
                                <div class="report-box zoom-in">
                                    <div class="box p-5">
                                        <div class="flex">
                                            <div class="ml-auto">
                                                <i data-lucide="shopping-cart"
                                                   class="report-box__icon text-primary"></i>
                                            </div>
                                        </div>
                                        <div class="text-3xl font-medium leading-8 mt-6">{{$number_of_violations}}</div>
                                        <div
                                            class="text-base text-slate-500 mt-1">{{trans('dashboard.Number_Of_Violations')}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- END: General Report -->


            </div>
            <!-- BEGIN: Weekly Top Products -->


            @if(tenant('id') ==  null)

                <div class="col-span-12 mt-10 2xl:col-span-9">
                    <div class="intro-y block sm:flex items-center h-10">
                        <h2 class="text-lg font-medium truncate mr-5">
                            @lang('dashboard.SubscriptionsEndingIn10Days')
                        </h2>

                    </div>
                    <div class="intro-y overflow-auto lg:overflow-visible mt-8 sm:mt-0">
                        <table class="table table-report sm:mt-2">
                            <thead>
                            <tr>

                                <th class="whitespace-nowrap">{{ trans('subscription.organization_name') }}</th>
                                <th class="whitespace-nowrap">{{ trans('subscription.package_name') }}</th>
                                <th class="whitespace-nowrap">{{ trans('subscription.start_date') }}</th>
                                <th class="whitespace-nowrap">{{ trans('subscription.end_date') }}</th>

                                <th class="whitespace-nowrap">{{ trans('subscription.price') }}</th>


                                <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(count($last_5_subscriptions) > 0)
                                @foreach($last_5_subscriptions as $key => $subscription)

                                    <tr>

                                        <td class="whitespace-nowrap">
                                            <a href="{{route('subscription.show',$subscription->uuid)}}"
                                               target="_blank">
                                                <h4 class="text-primary">
                                                    <b>{{ getTrans($subscription->organization->name, lang()) }}</b>
                                                </h4>
                                            </a>
                                        </td>
                                        <td class="whitespace-nowrap">
                                            <h4 class="text-primary">
                                                <b>{{ getTrans($subscription->package->name, lang()) }}</b>
                                            </h4>
                                        </td>
                                        <td class="whitespace-nowrap">{{ $subscription->start_date}}</td>
                                        <td class="whitespace-nowrap">{{ $subscription->end_date}}</td>
                                        {{--                            <td class="whitespace-nowrap">{{ ($subscription->subscriptionLifeTime)? getTrans($subscription->subscriptionLifeTime->display_name, lang()) : '-' }}</td>--}}

                                        <td class="whitespace-nowrap">{{ $subscription->package->price }}</td>


                                        <td class="whitespace-nowrap">
                                            <div class="dropdown">
                                                <button class="dropdown-toggle btn btn-outline-primary"
                                                        aria-expanded="false"
                                                        data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                                        data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                                <div class="dropdown-menu w-40">
                                                    <ul class="dropdown-content">
                                                        <li>
                                                            <a href="{{ route('subscription.show', [$subscription->uuid]) }}"
                                                               class="preloader_link dropdown-item"> <i
                                                                    data-lucide="eye"
                                                                    class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                            </a></li>
                                                        @if(tenant('id') == null)
                                                            {{--                                            <li><a href="{{ route('subscription.edit', [$subscription->uuid]) }}"--}}
                                                            {{--                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"--}}
                                                            {{--                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}--}}
                                                            {{--                                                        </a></li>--}}
                                                            <li>
                                                                <a href="{{ route('subscription.destroy', [$subscription->uuid]) }}"
                                                                   class="dropdown-item confirm-delete"> <i
                                                                        data-lucide="trash-2"
                                                                        class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }}
                                                                </a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>

                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9"
                                        class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                    </div>

                </div>
            @endif
            <!-- END: Weekly Top Products -->
        </div>
        @if(tenant('id') ==  null)

        {{--        @dd($last_5_organizations)--}}
        <div class="col-span-12 2xl:col-span-3">
            <div class="2xl:border-l -mb-10 pb-10">
                <div class="2xl:pl-6 grid grid-cols-12 gap-x-6 2xl:gap-x-0 gap-y-6">
                    <!-- BEGIN: Transactions -->
                    <div class="col-span-12 md:col-span-6 xl:col-span-4 2xl:col-span-12 mt-3 2xl:mt-8">
                        <div class="intro-x flex items-center h-10">
                            <h2 class="text-lg font-medium truncate mr-5">
                                <a href="{{route('organization.index')}}" target="_blank">{{trans('dashboard.NewOrganizations')}}</a>
                            </h2>
                        </div>
                        <div class="mt-5">
                            @foreach($last_5_organizations as $organization)
                                <div class="intro-x">
                                    <a href="{{route('organization.show',$organization->uuid)}}" target="_blank">
                                        <div class="box px-5 py-3 mb-3 flex items-center zoom-in">

                                            <div class="w-10 h-10 flex-none image-fit rounded-full overflow-hidden">
                                                <img alt="Logo" src="{{ $organization->logo}}">
                                            </div>
                                            <div class="ml-4 mr-auto">
                                                <div class="font-medium">{{$organization->name}}</div>
                                                <div
                                                    class="text-slate-500 text-xs mt-0.5">{{optional($organization->created_at)->format('d-m-Y')}}</div>
                                            </div>
                                            <div class="text-success">{{$organization->phone}}</div>

                                        </div>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <!-- END: Transactions -->

                </div>
            </div>
        </div>
        @endif

    </div>

@endsection
