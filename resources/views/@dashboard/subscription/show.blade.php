@extends('@dashboard._layouts.master')

@section('title') {{ trans('subscription.title') }} @endsection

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
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{ getTrans($data['subscription']->organization->name, lang()) }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <div class="grid grid-cols-12 gap-4">
                            @foreach(langs() as $lang)
                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('subscription.organization_name') }}({{ $lang }})</label>
                                    <input type="text" class="form-control"
                                           value="{{ ($data['subscription']->organization)? getTrans($data['subscription']->organization->name, lang()) : '-'}}"
                                           disabled>
                                </div>
                            @endforeach
                            @foreach(langs() as $lang)
                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('subscription.package_name') }} ({{ $lang }})</label>
                                    <input class="form-control" type="text"
                                           value="{{ getTrans($data['subscription']->package->name, $lang) }}" disabled>
                                </div>
                            @endforeach

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('subscription.start_date') }}</label>
                                <input type="text" class="form-control" value="{{ $data['subscription']->start_date }}"
                                       disabled>
                            </div>

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('subscription.end_date') }}</label>
                                <input type="text" class="form-control" value="{{ $data['subscription']->end_date }}"
                                       disabled>
                            </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('package.number_of_users') }}</label>
                                    <input type="text" class="form-control" value="{{ optional($data['subscription']->package)->number_of_users }}" disabled>
                                </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('package.price') }}</label>
                                    <input type="text" class="form-control" value="{{ optional($data['subscription']->package)->price }}" disabled>
                                </div>
                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('package.days') }}</label>
                                    <input type="text" class="form-control" value="{{ optional($data['subscription']->package)->days }}" disabled>
                                </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('subscription.subscription_status') }}</label>
                                <div class="mt-2">
                                    <div class="form-check form-switch">
                                        <input id="is_active" name="is_active"
                                               @if($data['subscription']->is_active == 1) checked @endif disabled
                                               value="1" class="form-check-input" type="checkbox">
                                        <label class="form-check-label" for="is_active">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Input -->
        </div>
    </div>

@endsection

@section('scripts')
    <script>

    </script>
@endsection
