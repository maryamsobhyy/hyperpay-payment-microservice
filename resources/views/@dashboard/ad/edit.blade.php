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
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Edit') }}</li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('ad.Edit_ad') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('ad.update', [$ad['data']['ad']->uuid]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="grid grid-cols-12 gap-4">

                                <div class="mb-3 col-span-4">
                                    <label for="organization_uuid" class="form-label">{{ trans('ad.organization') }}</label>
                                    <select name="organization_uuid" class="tom-select w-full form-control @error('organization_uuid') border-danger @enderror" required id="organization_uuid">
                                        @foreach($organizations as $index => $organization)
                                            <option @if($ad['data']['ad']->organization_id == $index) selected @endif value="{{ $index }}">{{ $organization }}</option>
                                        @endforeach
                                    </select>

                                    @error('organization_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3 col-span-4">
                                    <label for="ad_place_uuid" class="form-label">{{ trans('ad.ad_place') }}</label>
                                    <select name="ad_place_uuid" class="tom-select w-full form-control @error('ad_place_uuid') border-danger @enderror" required id="ad_place_uuid">
                                        @foreach($adPlaces as $adPlace)
                                            <option @if($ad['data']['ad']->lookup_ad_place_id == $adPlace->id) selected @endif value="{{ $adPlace->uuid }}">{{ getTrans($adPlace->name, lang()) }}</option>
                                        @endforeach
                                    </select>

                                    @error('ad_place_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                @foreach(langs() as $lang)
                                    <div class="col-span-4">
                                        <label class="form-label" for="name_{{ $lang }}">{{ trans('ad.name') }} ({{ $lang }})</label>
                                        <input class="form-control @error('name_'.$lang) border-danger @enderror "
                                               id="name_{{ $lang }}"
                                               type="text" name="name_{{ $lang }}"
                                               placeholder="{{ trans('general.enter') }} {{ trans('ad.name') }} {{ $lang }} .." value="{{ getTrans($ad['data']['ad']->name, $lang) }}">

                                        @error('name_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class="col-span-4">
                                    <label for="stat_date" class="form-label">{{ trans('organization.stat_date') }}</label>
                                    <input id="stat_date" name="start_date" type="date" class="form-control @error('stat_date') border-danger @enderror"
                                           placeholder="{{ trans('organization.enter_stat_date') }}" value="{{ date("Y-m-d",  strtotime($ad['data']['ad']->start_date)) }}" required>
                                    @error('stat_date')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-span-4">
                                    <label for="end_date" class="form-label">{{ trans('organization.end_date') }}</label>
                                    <input id="end_date" name="end_date" type="date" class="form-control @error('end_date') border-danger @enderror" placeholder="{{ trans('organization.enter_end_date') }}" value="{{ date("Y-m-d",  strtotime($ad['data']['ad']->end_date))  }}" required>
                                    @error('end_date')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-span-4">
                                    <label for="" class="form-label">{{ trans('ad.ad_status') }}</label>

                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active" @if($ad['data']['ad']->is_active == 1) checked @endif class="form-check-input" value="1" type="checkbox">
                                            <label class="form-check-label" for="is_active">Active</label>
                                        </div>
                                    </div>

                                    @error('is_active')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i data-lucide="save" class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}</button>
                            </div>
                        </form>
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
