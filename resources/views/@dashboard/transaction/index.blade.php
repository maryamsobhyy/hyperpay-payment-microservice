@extends('@dashboard._layouts.master')

@section('title') {{ trans('transaction.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('transaction.index') }}">{{ trans('general.TransactionLogs') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">{{ trans('general.TransactionLogs') }}</h2>

    </div>
    <div class="intro-y col-span-12 lg:col-span-6">
        @include('@dashboard.transaction.search_form')

    </div>

    <hr class="my-4"/>

    <div class="intro-y col-span-12">
        <div class="overflow-auto">
            <table class="table table-report -mt-2">
                <thead>
                <tr>

                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.package_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.code') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.description') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.checkout_id') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.payment_id') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.client_name') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.client_phone') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.price') }}</th>
                    <th class="whitespace-nowrap">{{ trans('transaction.created_at') }}</th>
                </tr>
                </thead>
                <tbody>
                @if(count($data['TransactionLogs']) > 0)
                    @foreach($data['TransactionLogs'] as $key => $transaction)
                        <tr>
                            <td class="whitespace-nowrap">{{ ++$key }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->package_name }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->code }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->description }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->checkout_id }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->payment_id }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->client_name }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->client_phone }}</td>
                            <td class="whitespace-nowrap">{{ $transaction->price }}</td>
                            <td class="whitespace-nowrap">{{ optional($transaction->created_at)->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9" class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $data['TransactionLogs']->links() }}
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
