@extends('@dashboard._layouts.master')

@section('title') {{ trans('invoice.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a></li>
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('report.index') }}">{{ trans('general.Report') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

{{--    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">--}}
{{--        <h2 class="text-lg font-medium mr-auto">{{ trans('general.Invoices') }}</h2>--}}
{{--        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">--}}
{{--            <a href="{{ route('invoice.create') }}" class="preloader_link btn btn-primary shadow-md mr-2 tooltip" title="{{ trans('general.Add_New') }}">--}}
{{--                {{ trans('general.Add_New') }} <i class="ml-1 w-4 h-4" data-lucide="plus"></i>--}}
{{--            </a>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.report.invoice.search_form')

    </div>

    <hr class="my-4"/>

<div class="box-x">

    <button class="btn btn-primary w- mr-2 mb-4" onclick="downloadExcel()">

        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" icon-name="file"
             data-lucide="file" class="lucide lucide-file w-4 h-4 mr-2">
            <path d="M14.5 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V7.5L14.5 2z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
        </svg>

        {{trans('reports.Download Excel')}}
    </button>

</div>
<br>
<div class="intro-y box col-span-12">


    <div class="overflow-auto">
        <table class="table">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.organization_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.package_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.cost') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.vat') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.payment_method') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.created_at') }}</th>


                </tr>
                </thead>
                <tbody>

                @if(count($data) > 0)
                    @foreach($data as $key => $invoice)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $invoice->organization->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ getTrans($invoice->package->name,lang())}}</td>
                            <td class="whitespace-nowrap">{{ $invoice->cost}}</td>
                            <td class="whitespace-nowrap">{{ $invoice->vat}}</td>
                            <td class="whitespace-nowrap">{{  isset($invoice->payment_method_type) ?  getTrans($invoice->payment_method_type->display_name,lang()) : trans('invoice.notFound')  }}</td>

                            <td class="whitespace-nowrap">{{ optional($invoice->created_at)->format('Y-m-d')}}</td>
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

    </div>

@endsection

@section('scripts')

    <script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>


        function downloadExcel() {
            $("#loading_div").show();
            var $inputs = $('#filterSearch :input');

            var values = {};
            $inputs.each(function () {
                values[this.name] = $(this).val();
            });
            var url = '{{route('invoice.report.download')}}' + '?' + $.param(values);
            window.open(url, "_blank");
            $("#loading_div").hide();

        }

        {{--$("#search_type").on('change', function () {--}}
        {{--    var search_type = $(this).val();--}}
        {{--    $.ajax({--}}
        {{--        url: '{{route('notes.report.search_type')}}',--}}
        {{--        type: 'GET',--}}
        {{--        data: {--}}
        {{--            search_type: search_type--}}
        {{--        }, success: function (data) {--}}
        {{--            console.log(data.data);--}}
        {{--            $("#performable_id").html(data.data);--}}
        {{--            $("#performable_id").select2();--}}
        {{--        }--}}
        {{--    });--}}
        {{--});--}}

    </script>
@endsection
