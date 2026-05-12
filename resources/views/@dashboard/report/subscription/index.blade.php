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
                                           href="{{ route('report.index') }}">{{ trans('general.Report') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.2/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.4/css/buttons.dataTables.min.css">
@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Subscriptions') }}</h2>

    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.report.subscription.search_form')

    </div>

    <hr class="my-4"/>
    @can('download_report')
        <div class="box-x">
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
        </div>
    @endcan
    <br>
    <div class="intro-y box col-span-12">
        <div class="overflow-auto">

            <table class="table">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.organization_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.package_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.start_date') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.end_date') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.days') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.price') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.is_active') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.created_by') }}</th>
                    <th class="whitespace-nowrap">{{ trans('subscription.updated_by') }}</th>
                    {{--                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>--}}
                </tr>
                </thead>
                <tbody>
                @if(count($data) > 0)
                    @foreach($data as $key => $subscription)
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
                            <td class="whitespace-nowrap">{{ $subscription->package->days}}</td>
                            <td class="whitespace-nowrap">{{ $subscription->package->price }}</td>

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
            var url = '{{route('subscription.report.download')}}' + '?' + $.param(values);
            window.open(url, "_blank");
            $("#loading_div").hide();

        }

    </script>

@endsection
