@extends('@dashboard._layouts.master')

@section('title') {{ trans('lookup.title') }} @endsection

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
            <li class="breadcrumb-item"><a class="preloader_link" href="{{ route('lookup.index') }}">{{ trans('general.Lookups') }}</a></li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('lookup.Edit_lookup') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('lookup.update', [$lookup['data']['lookup']->uuid]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="grid grid-cols-12 gap-4">
                                <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="parent" class="form-label">{{ trans('lookup.parent') }}</label>
                                    <select name="parent" class="tom-select w-full form-control @error('parent') border-danger @enderror" required id="parent">
                                        <option value="0">{{ trans('lookup.no_parent') }}</option>
                                        @foreach($parents['data']['lookups'] as $parent)
                                            <option @if($lookup['data']['lookup']->parent_id == $parent->id) selected @endif value="{{ $parent->uuid }}">{{ getTrans($parent->display_name, lang()) }}</option>
                                        @endforeach
                                    </select>

                                    @error('parent')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-3" id="hiddenFlag" style="@if($organization_type_uuid->id != $lookup['data']['lookup']->parent_id)display: none @endif">
                                    <label for="flag" class="form-label">{{ trans('lookup.flag') }}</label>
                                    <select name="flag"
                                            class="tom-select w-full form-control @error('flag') border-danger @enderror"
                                            required id="flag">
                                        <option value="">{{ trans('lookup.no_flag') }}</option>
                                        <option value="0" @if($lookup['data']['lookup']->flag == 0) selected @endif>{{trans('lookup.false')}}</option>
                                        <option value="1" @if($lookup['data']['lookup']->flag == 1) selected @endif>{{trans('lookup.true')}}</option>
                                    </select>

                                    @error('flag')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>






                                <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-3" id="hiddenAssignTo" style="@if($note->id != $lookup['data']['lookup']->parent_id)display: none @endif">
                                    <label for="flag" class="form-label">{{ trans('lookup.AssignTo') }}</label>
                                    <select name="flag"
                                            class="tom-select w-full form-control @error('flag') border-danger @enderror"
                                            required id="flag">

                                        <option value="0" @if($lookup['data']['lookup']->flag == 0) selected @endif>{{trans('lookup.employee')}}</option>
                                        <option value="1" @if($lookup['data']['lookup']->flag == 1) selected @endif>{{trans('lookup.entity')}}</option>
                                    </select>

                                    @error('flag')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>






                                <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="related" class="form-label">{{ trans('lookup.related') }}</label>
                                    <select name="related" class="tom-select w-full form-control @error('related') border-danger @enderror" required id="related">
                                        <option value="0">{{ trans('lookup.no_related') }}</option>
                                        @foreach($related['data']['lookups'] as $related)
                                            <option @if($lookup['data']['lookup']->related_id == $related->id) selected @endif value="{{ $related->uuid }}">{{ getTrans($related->display_name, lang()) }}</option>
                                        @endforeach
                                    </select>

                                    @error('related')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="name" class="form-label">{{ trans('lookup.name') }}</label>
                                    <span class="asterisk" style="color: red;"> * </span>
                                    <input id="name" name="name" type="text" class="form-control @error('name') border-danger @enderror" placeholder="{{ trans('lookup.enter_name') }}" value="{{ $lookup['data']['lookup']->name }}" required>
                                    @error('name')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                @foreach(langs() as $lang)
                                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                        <label class="form-label" for="display_name_{{ $lang }}">{{ trans('lookup.display_name') }} ({{ $lang }})</label>
                                        <span class="asterisk" style="color: red;"> * </span>
                                        <input class="form-control @error('display_name_'.$lang) border-danger @enderror "
                                               id="display_name_{{ $lang }}"
                                               type="text" name="display_name_{{ $lang }}"
                                               placeholder="{{ trans('general.enter') }} {{ trans('lookup.display_name') }} {{ $lang }} .." value="{{ getTrans($lookup['data']['lookup']->display_name, $lang) }}">

                                        @error('display_name_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach

                                @foreach(langs() as $lang)
                                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                        <label class="form-label" for="details_{{ $lang }}">{{ trans('lookup.details') }} ({{ $lang }})</label>
                                        <input class="form-control @error('details_'.$lang) border-danger @enderror "
                                               id="details_{{ $lang }}"
                                               type="text" name="details_{{ $lang }}"
                                               placeholder="{{ trans('general.enter') }} {{ trans('lookup.details') }} {{ $lang }} .." value="{{ getTrans($lookup['data']['lookup']->details, $lang) }}">

                                        @error('details_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach


                                <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label class="form-label" for="image">{{ trans('branch.image') }} </label>
                                    <div class="form-t-input-upload">
                                        <p>{{trans('general.upload')}}</p>

                                        <button type="button">
                                            <!-- <input type="file" onchange="loadFile11(event)" id="inpFile11" name="image"> -->
                                            <input
                                                class="form-control fileinput @error('image') border-danger @enderror "
                                                id="image" type="file" name="image">
                                            {{trans('general.upload')}}
                                        </button>
                                    </div>

                                    @error('image')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="" class="form-label">{{ trans('lookup.lookup_status') }}</label>

                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active" @if($lookup['data']['lookup']->is_active == 1) checked @endif value="1" class="form-check-input" type="checkbox">
                                            <label class="form-check-label" for="is_active">{{trans('general.active')}}</label>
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
        $('.fileinput').change(function () {
            var filename = $(this).val().split('\\').pop();
            $('.form-t-input-upload p').html(filename);
        });

        function getFlag(type_uuid) {

            // Get the selected value
            var selectedValue = $('#parent_id').val();


            // If the selected value is org_uuid, show the hidden select input, otherwise hide it
            if (selectedValue == type_uuid) {
                $('#hiddenFlag').show();
            } else {
                $('#hiddenFlag').hide();
            }

        }
    </script>
@endsection
