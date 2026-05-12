@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('organization.title') }}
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
                                           href="{{ route('organization.index') }}">{{ trans('general.Organizations') }}</a>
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
                <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{ getTrans($data['organization']->name, lang()) }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <div class="grid grid-cols-12 gap-4">
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.organization_type') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ ($data['organization']->organizationType)? getTrans($data['organization']->organizationType->display_name, lang()) : '-'}}"
                                       disabled>
                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.owner_name') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ $data['organization']->owner_name}}"
                                       disabled>
                            </div>

                            @foreach(langs() as $lang)
                                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                    <label class="form-label">{{ trans('organization.name') }} ({{ $lang }})</label>
                                    <input class="form-control" type="text"
                                           value="{{ getTrans($data['organization']->name, $lang) }}" disabled>
                                </div>
                            @endforeach

                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.code') }}</label>
                                <input type="text" class="form-control" value="{{ $data['organization']->code }}"
                                       disabled>
                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.email') }}</label>
                                <input type="text" class="form-control" value="{{ $data['organization']->email }}"
                                       disabled>
                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.phone') }}</label>
                                <input type="text" class="form-control" value="{{ $data['organization']->phone }}"
                                       disabled>
                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.domain') }}</label>
                                <input type="text" class="form-control" value="{{ $data['organization']->domain }}"
                                       disabled>
                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.commercial_registration_no') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ $data['organization']->commercial_registration_no }}"
                                       disabled>
                            </div>

                            <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
                                <label for="organization_activity_uuid"
                                       class="form-label">{{ trans('organization.organization_activity') }}</label>

                                <select name=""
                                        class="tom-select w-full form-control @error('organization_activity_uuid') border-danger @enderror"
                                        id="" multiple disabled>
                                    @foreach($organization_activities as $type)
                                        <option
                                                @if( isset($data['organization']) && in_array(  $type->id,$data['organization']->organizationActivities()->pluck('activity_id')->toArray())) selected
                                                @endif value="{{ $type->uuid }}">{{ getTrans($type->display_name, lang()) }}</option>
                                    @endforeach
                                </select>


                            </div>
                            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                                <label class="form-label">{{ trans('organization.organization_status') }}</label>
                                <div class="mt-2">
                                    <div class="form-check form-switch">
                                        <input id="is_active" name="is_active"
                                               @if($data['organization']->is_active == 1) checked @endif disabled
                                               value="1" class="form-check-input" type="checkbox">
                                        <label class="form-check-label" for="is_active">{{trans('general.active')}}</label>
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
