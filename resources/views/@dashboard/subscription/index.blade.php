@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('subscription.title') }}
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
                                           href="{{ route('subscription.index') }}">{{ trans('general.Subscriptions') }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Subscriptions') }}</h2>
        @if(tenant('id') == null)
            <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
                <a href="{{ route('subscription.create') }}"
                   class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">
                    {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>
                </a>
            </div>
        @endif
    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.subscription.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.organization_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.package_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.start_date') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.end_date') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.days') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.price') }}</th>
                    <th class="whitespace-nowrap">{{ trans('package.number_of_users') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.updated_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['subscriptions']) > 0)
                    @foreach($data['subscriptions'] as $key => $subscription)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">
                                    <b>{{ getTrans($subscription->organization->name, lang()) }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ getTrans($subscription->package->name, lang()) }}</b>
                                </h4>
                            </td>
                            <td class="whitespace-nowrap">{{ $subscription->start_date}}</td>
                            <td class="whitespace-nowrap">{{ $subscription->end_date}}</td>
                            {{--                            <td class="whitespace-nowrap">{{ ($subscription->subscriptionLifeTime)? getTrans($subscription->subscriptionLifeTime->display_name, lang()) : '-' }}</td>--}}
                            <td class="whitespace-nowrap">{{ $subscription->package->days}}</td>
                            <td class="whitespace-nowrap">{{ $subscription->package->price }}</td>
                            <td class="whitespace-nowrap">{{ optional($subscription->package)->number_of_users }}</td>
                            <td class="whitespace-nowrap">
                                @if($subscription->is_active == 1)
                                    <span class="btn btn-success btn-sm">{{ trans('subscription.yes') }}</span>
                                @else
                                    <span class="btn btn-danger btn-sm">{{ trans('subscription.no') }}</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($subscription->createdByUser)? $subscription->createdByUser->name : 'System' }}</h4>
                                <span class="text-gray-200">{{ custom_date($subscription->created_at) }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <h4 class="text-primary">{{ ($subscription->updatedByUser)? $subscription->updatedByUser->name : '' }}</h4>
                                <span
                                    class="text-gray-200">{{ ($subscription->updatedByUser)? custom_date($subscription->updated_at) : '' }}</span>
                            </td>

                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li>
                                                <a href="{{ route('subscription.show', [$subscription->uuid]) }}"
                                                   class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                </a></li>
                                            @if($subscription->is_active == 1)
                                                <li>
                                                    <a href="{{ route('subscription.stop', [$subscription->uuid]) }}"
                                                       class="preloader_link dropdown-item"> <i
                                                            data-lucide="alert-triangle"
                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.stop') }}
                                                    </a></li>
                                            @endif

                                            @if(tenant('id') == null)
                                                {{--                                            <li><a href="{{ route('subscription.edit', [$subscription->uuid]) }}"--}}
                                                {{--                                                   class="preloader_link dropdown-item"> <i data-lucide="edit"--}}
                                                {{--                                                                                            class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }}--}}
                                                {{--                                                </a></li>--}}
                                                <li><a href="{{ route('subscription.destroy', [$subscription->uuid]) }}"
                                                       class="dropdown-item confirm-delete"> <i data-lucide="trash-2"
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

    <div class="mt-4">
        {{ $data['subscriptions']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
