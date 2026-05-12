@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('invoice.title') }}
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
                                           href="{{ route('invoice.index') }}">{{ trans('general.Invoices') }}</a></li>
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
        @include('@dashboard.invoice.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.organization_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.package_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.cost') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.vat') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.payment_method') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.paid_status') }}</th>
                    <th class="whitespace-nowrap">{{ trans('invoice.created_at') }}</th>

                    <th class="whitespace-nowrap">{{ trans('general.control') }}</th>
                </tr>
                </thead>
                <tbody>

                @if(count($data['invoices']) > 0)
                    @foreach($data['invoices'] as $key => $invoice)

                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">
                                <h4 class="text-primary"><b>{{ $invoice->organization->name }}</b></h4>
                            </td>
                            <td class="whitespace-nowrap">{{ getTrans($invoice->package->name,lang())}}</td>
                            <td class="whitespace-nowrap">{{ $invoice->cost}}</td>
                            <td class="whitespace-nowrap">{{ $invoice->vat}}</td>
                            <td class="whitespace-nowrap">{{  $invoice->payment_type ?? trans('invoice.notFound')  }}</td>
                            <td class="whitespace-nowrap">{{  $invoice->paid == 1  ? trans('invoice.paid') :  trans('invoice.notPaid')  }}</td>

                            {{--                            <td class="whitespace-nowrap">{{ ($invoice->branch)? getTrans($invoice->branch->name, lang()) : '-' }}</td>--}}




                            {{--                            <td class="whitespace-nowrap">--}}
                            {{--                                @if($invoice->is_active == 1)--}}
                            {{--                                    <span class="btn btn-success btn-sm">{{ trans('invoice.yes') }}</span>--}}
                            {{--                                @else--}}
                            {{--                                    <span class="btn btn-danger btn-sm">{{ trans('invoice.no') }}</span>--}}
                            {{--                                @endif--}}
                            {{--                            </td>--}}


                            {{--                            <td class="whitespace-nowrap">--}}
                            {{--                                <h4 class="text-primary">{{ ($invoice->createdByUser)? $invoice->createdByUser->name : 'System' }}</h4>--}}
                            {{--                                <span class="text-gray-200">{{ custom_date($invoice->created_at) }}</span>--}}
                            {{--                            </td>--}}

                            {{--                            <td class="whitespace-nowrap">--}}
                            {{--                                <h4 class="text-primary">{{ ($invoice->updatedByUser)? $invoice->updatedByUser->name : '' }}</h4>--}}
                            {{--                                <span class="text-gray-200">{{ ($invoice->updatedByUser)? custom_date($invoice->updated_at) : '' }}</span>--}}
                            {{--                            </td>--}}
                            <td class="whitespace-nowrap">{{ optional($invoice->created_at)->format('Y-m-d')}}</td>
                            <td class="whitespace-nowrap">
                                <div class="dropdown">
                                    <button class="dropdown-toggle btn btn-outline-primary" aria-expanded="false"
                                            data-tw-toggle="dropdown">{{ trans('general.Actions') }} <i
                                            data-lucide="chevron-down" class="w-4 h-4 ml-2"></i></button>
                                    <div class="dropdown-menu w-40">
                                        <ul class="dropdown-content">
                                            <li>

                                            @if( $invoice->paid == 1 )
                                                    <a href="{{ route('invoice.show', [$invoice->uuid]) }}"
                                                       class="preloader_link dropdown-item"> <i data-lucide="eye"
                                                                                                class="w-4 h-4 mr-2"></i> {{ trans('general.Show') }}
                                                    </a>
                                                @else

                                                {{ trans('invoice.notPaid')}}
                                                @endif


                                            </li>
                                            {{--                                            <li> <a href="{{ route('invoice.edit', [$invoice->uuid]) }}" class="preloader_link dropdown-item"> <i data-lucide="edit" class="w-4 h-4 mr-2"></i> {{ trans('general.Edit') }} </a> </li>--}}
                                            {{--                                            <li> <a href="{{ route('invoice.destroy', [$invoice->uuid]) }}" class="dropdown-item confirm-delete"> <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> {{ trans('general.Delete') }} </a> </li>--}}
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
        {{ $data['invoices']->links() }}
    </div>

@endsection

@section('scripts')
    {{--    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>--}}
    <script>

        // $('.select3').select2({
        //
        //     maximumSelectionLength: 2,
        //     placeholder: 'This is my placeholder',
        //     allowClear: true
        // });
    </script>
@endsection
