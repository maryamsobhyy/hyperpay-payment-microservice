@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('lookup.title') }}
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
                                           href="{{ route('lookup.index') }}">{{ trans('general.Lookups') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Create') }}</li>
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
                        <i data-lucide="plus-square"
                           class="w-5 h-5 inline-block"></i> {{ trans('lookup.Create_new_lookup') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('lookup.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="grid grid-cols-12 gap-4">
                                <div class="mb-3 col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="parent" class="form-label">{{ trans('lookup.parent') }}</label>
                                    <select name="parent"
                                            class="tom-select form-control @error('parent') border-danger @enderror"
                                            required id="parent_id"
                                            onchange="handleOnChange('{{$organization_type_uuid->uuid}}', '{{$note->uuid}}')">
                                        <option value="0">{{ trans('lookup.no_parent') }}</option>
                                        @foreach($parents['data']['lookups'] as $parent)
                                            <option value="{{ $parent->uuid }}">{{ getTrans($parent->display_name, lang()) }}</option>
                                        @endforeach
                                    </select>

                                    @error('parent')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                <div class="mb-3 col-span-12 sm:col-span-6 xl:col-span-3" id="hiddenFlag" style="display: none">
                                    <label for="flag" class="form-label">{{ trans('lookup.flag') }}</label>
                                    <select name="flag"
                                            class="tom-select w-full form-control @error('flag') border-danger @enderror"
                                            id="flag">
                                        <option value="">{{ trans('lookup.no_flag') }}</option>
                                        <option value="0">{{"False"}}</option>
                                        <option value="1">{{"True"}}</option>
                                    </select>

                                    @error('flag')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3 col-span-12 sm:col-span-6 xl:col-span-3" id="hiddenAssignTo" style="display: none">
                                    <label for="AssignTo" class="form-label">{{ trans('lookup.AssignTo') }}</label>
                                    <select name="flag"
                                            class="tom-select w-full form-control @error('AssignTo') border-danger @enderror"
                                            id="AssignTo">
                                        <option value="0">{{trans('lookup.employee')}}</option>
                                        <option value="1">{{trans('lookup.entity')}}</option>
                                    </select>

                                    @error('AssignTo')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3 col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="related" class="form-label">{{ trans('lookup.related') }}</label>
                                    <select name="related"
                                            class="tom-select w-full form-control @error('related') border-danger @enderror"
                                            required id="related">
                                        <option value="0">{{ trans('lookup.no_related') }}</option>
                                        @foreach($related['data']['lookups'] as $related)
                                            <option value="{{ $related->uuid }}">{{ getTrans($related->display_name, lang()) }}</option>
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
                                    <input id="name" name="name" type="text"
                                           class="form-control @error('name') border-danger @enderror"
                                           placeholder="{{ trans('lookup.enter_name') }}" value="{{ old('name') }}"
                                           required>
                                    @error('name')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                @foreach(langs() as $lang)
                                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                        <label class="form-label"
                                               for="display_name_{{ $lang }}">{{ trans('lookup.display_name') }}
                                            ({{ $lang }})</label>
                                        <span class="asterisk" style="color: red;"> * </span>
                                        <input
                                            class="form-control @error('display_name_'.$lang) border-danger @enderror"
                                            id="display_name_{{ $lang }}"
                                            type="text" name="display_name_{{ $lang }}"
                                            placeholder="{{ trans('general.enter') }} {{ trans('lookup.display_name') }} {{ $lang }} .."
                                            value="{{ old('display_name_' . $lang) }}">
                                        @error('display_name_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach

                                @foreach(langs() as $lang)
                                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                        <label class="form-label"
                                               for="details_{{ $lang }}">{{ trans('lookup.details') }} ({{ $lang }}
                                            )</label>
                                        <input class="form-control @error('details_'.$lang) border-danger @enderror "
                                               id="details_{{ $lang }}"
                                               type="text" name="details_{{ $lang }}"
                                               placeholder="{{ trans('general.enter') }} {{ trans('lookup.details') }} {{ $lang }} .."
                                               value="{{ old('details_' . $lang) }}">

                                        @error('details_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                                    <label for="" class="form-label">{{ trans('lookup.lookup_status') }}</label>
                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active" checked class="form-check-input"
                                                   value="1" type="checkbox">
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
                                <button type="submit" class="btn btn-primary"><i data-lucide="save"
                                                                                 class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}
                                </button>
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
        function handleOnChange(organizationUuid, noteUuid) {
            getFlag(organizationUuid);
            getAssignTo(noteUuid);
        }

        function getFlag(type_uuid) {
            var selectedValue = $('#parent_id').val();
            if (selectedValue == type_uuid) {
                $('#hiddenFlag').show();
                $('#hiddenAssignTo').hide();
            } else {
                $('#hiddenFlag').hide();
            }
        }

        function getAssignTo(type_uuid) {
            var selectedValue = $('#parent_id').val();
            if (selectedValue == type_uuid) {
                $('#hiddenAssignTo').show();
                $('#hiddenFlag').hide();
            } else {
                $('#hiddenAssignTo').hide();
            }
        }

        $('.fileinput-remove').on('click', function () {
            $('.hiddeninput').remove();
        });
    </script>
@endsection
