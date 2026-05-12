@extends('@dashboard._layouts.master')

@section('title') {{ trans('package.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('package.index') }}">{{ trans('general.Packages') }}</a></li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('package.Edit_package') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('package.update', [$package['data']['package']->uuid]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="grid grid-cols-12 gap-4">

                                <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label for="package_life_time_uuid" class="form-label">{{ trans('package.package_life_time') }}</label>
                                    <select name="package_life_time_uuid" class="tom-select w-full form-control @error('package_life_time_uuid') border-danger @enderror" required id="package_life_time_uuid">
                                        @foreach($package_life_times as $time)
                                            <option @if($package['data']['package']->lookup_package_life_time_id == $time->id) selected @endif value="{{ $time->uuid }}">{{ getTrans($time->display_name, lang()) }}</option>
                                        @endforeach
                                    </select>

                                    @error('package_life_time_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                @foreach(langs() as $lang)
                                    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                        <label class="form-label" for="name_{{ $lang }}">{{ trans('package.name') }} ({{ $lang }})</label>
                                        <input class="form-control @error('name_'.$lang) border-danger @enderror "
                                               id="name_{{ $lang }}"
                                               type="text" name="name_{{ $lang }}"
                                               placeholder="{{ trans('general.enter') }} {{ trans('package.name') }} {{ $lang }} .." value="{{ getTrans($package['data']['package']->name, $lang) }}">

                                        @error('name_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label for="number_of_users" class="form-label">{{ trans('package.number_of_users') }}</label>
                                    <input id="number_of_users" name="number_of_users" type="number" class="form-control @error('number_of_users') border-danger @enderror" placeholder="{{ trans('package.enter_number_of_users') }}" value="{{ $package['data']['package']->number_of_users }}" required>
                                    @error('number_of_users')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label for="price" class="form-label">{{ trans('package.price') }}</label>
                                    <input id="price" name="price" type="text" class="form-control @error('price') border-danger @enderror" placeholder="{{ trans('package.enter_price') }}" value="{{ $package['data']['package']->price }}" required>
                                    @error('price')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label for="" class="form-label">{{ trans('package.package_status') }}</label>

                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active" @if($package['data']['package']->is_active == 1) checked @endif class="form-check-input" value="1" type="checkbox">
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
