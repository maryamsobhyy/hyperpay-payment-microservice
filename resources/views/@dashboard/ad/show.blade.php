@extends('@dashboard._layouts.master')

@section('title') {{ trans('ad.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('ad.index') }}">{{ trans('general.Ads') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{ getTrans($data['ad']->name, lang()) }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4">
                                    <label class="form-label">{{ trans('ad.organization') }}</label>
                                    <input type="text" class="form-control" value="{{ ($data['ad']->organization)? getTrans($data['ad']->organization->name, lang()) : '-'}}" disabled>
                                </div>

                                @foreach(langs() as $lang)
                                    <div class="col-span-4">
                                        <label class="form-label">{{ trans('ad.name') }} ({{ $lang }})</label>
                                        <input class="form-control" type="text" value="{{ getTrans($data['ad']->name, $lang) }}" disabled>
                                    </div>
                                @endforeach

                                <div class="col-span-4">
                                    <label class="form-label">{{ trans('ad.ad_status') }}</label>
                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active" @if($data['ad']->is_active == 1) checked @endif disabled value="1" class="form-check-input" type="checkbox">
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
