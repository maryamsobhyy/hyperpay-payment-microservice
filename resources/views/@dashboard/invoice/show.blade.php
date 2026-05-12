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
                                           href="{{ route('invoice.index') }}">{{ trans('general.Invoice') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">
            Invoice Layout
        </h2>
        @if(isset($data['invoice']->pdf_file))
            <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
                <a download href="{{$data['invoice']->pdf_file}}">
                    <button class="btn btn-primary shadow-md mr-2">{{trans('general.download')}}</button>
                </a>

            </div>
        @endif

    </div>
    <!-- BEGIN: Invoice -->
    <div class="intro-y box overflow-hidden mt-5">
        <div class="border-b border-slate-200/60 dark:border-darkmode-400 text-center sm:text-left">
            <div class="px-5 py-2 sm:px-8  sm:py-5">
                <div class="text-primary font-semibold text-3xl">{{trans('general.INVOICE')}}</div>
                <div class="mt-2"> Receipt <span class="font-medium">#{{$data['invoice']->uuid}}</span></div>
                <div class="mt-1">{{$data['invoice']->created_at->format('M d, Y')}}</div>
            </div>
            <div class="flex flex-col lg:flex-row px-5 sm:px-8 pt-4 pb-4 sm:pb-10">
                <div>
                    <div class="text-base text-slate-500">{{trans('general.Client Details')}}</div>
                    <div class="text-lg font-medium text-primary mt-2">{{$data['invoice']->organization->name}}</div>
                    <div class="mt-1">{{$data['invoice']->organization->email}}</div>
                    <div class="mt-1">{{getTrans($data['invoice']->package->name,lang()  )}}</div>

                </div>
                <div class="lg:text-right mt-10 lg:mt-0 lg:ml-auto">
                    <div class="text-base text-slate-500">{{ trans('invoice.payment_method') }}</div>
                    <div
                        class="text-lg font-medium text-primary mt-2">{{  $data['invoice']->payment_type ?  $data['invoice']->payment_type   : trans('invoice.notFound') }}</div>
                    {{--                    <div class="mt-1">left4code@gmail.com</div>--}}
                </div>
            </div>
        </div>
        <div class="px-5 sm:px-8 py-10 sm:py-5">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                    <tr>
                        <th class="border-b-2 dark:border-darkmode-400 whitespace-nowrap">{{trans('invoice.package_name')}}</th>
                        <th class="border-b-2 dark:border-darkmode-400 text-right whitespace-nowrap">{{trans('general.numOfUsers')}}</th>
                        <th class="border-b-2 dark:border-darkmode-400 text-right whitespace-nowrap">{{trans('general.Start Date')}}</th>
                        <th class="border-b-2 dark:border-darkmode-400 text-right whitespace-nowrap">{{trans('general.End Date')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="border-b dark:border-darkmode-400">
                            <div
                                class="font-medium whitespace-nowrap">{{getTrans($data['invoice']->package->name,lang()  )}}</div>

                        </td>
                        <td class="text-right border-b dark:border-darkmode-400 w-32">{{$data['invoice']->package->number_of_users}}</td>
                        <td class="text-right border-b dark:border-darkmode-400 w-32">{{$data['invoice']->start_date}}</td>
                        <td class="text-right border-b dark:border-darkmode-400 w-32 font-medium">{{$data['invoice']->end_date}}</td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="px-5 sm:px-8 pb-10 sm:pb-5 flex flex-col-reverse sm:flex-row">
            <div class="text-center sm:text-left mt-10 sm:mt-0">


                <div class="logo">
                    {!! $data['qrCode'] !!}
                </div>
            </div>
            <div class="text-center sm:text-right sm:ml-auto">
                <div class="text-base text-slate-500">{{trans('general.Total Amount')}}</div>
                <div class="text-xl text-primary font-medium mt-2">{{$data['invoice']->cost}}</div>
                <div class="mt-1">{{trans('general.Taxes included')}}</div>
            </div>
        </div>
    </div>
    <!-- END: Invoice -->

@endsection

@section('scripts')
    <script>

    </script>
@endsection
