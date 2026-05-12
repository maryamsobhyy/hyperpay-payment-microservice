@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('setting.title') }}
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
                                           href="{{ route('setting.index') }}">{{ trans('general.Settings') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.List') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="intro-y col-span-12">
        <form action="{{route('setting.store')}}" method="post" enctype="multipart/form-data">
            @csrf

            <!-- BEGIN: Boxed Tab -->
            <div class="intro-y box mt-5">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{trans('setting.SettingInformation')}}
                    </h2>

                </div>
                <div id="boxed-tab" class="p-5">
                    <div class="preview">
                        <ul class="nav nav-boxed-tabs" role="tablist">
                            @if(tenant('id') == null)
                                <li id="example-3-tab" class="nav-item flex-1" role="presentation">
                                    <button class="nav-link w-full py-2 active" data-tw-toggle="pill"
                                            data-tw-target="#example-tab-3" type="button" role="tab"
                                            aria-controls="example-tab-3"
                                            aria-selected="true">{{trans('setting.aboutUs')}}
                                    </button>
                                </li>
                            @endif
                            <li id="example-4-tab" class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-2" data-tw-toggle="pill"
                                        data-tw-target="#example-tab-4" type="button" role="tab"
                                        aria-controls="example-tab-4"
                                        aria-selected="false"> {{trans('setting.generalSetting')}}
                                </button>
                            </li>
                            @if(tenant('id') == null)
                                <li id="example-4-tab" class="nav-item flex-1" role="presentation">
                                    <button class="nav-link w-full py-2  @if(tenant('id') != null) active @endif  "
                                            data-tw-toggle="pill"
                                            data-tw-target="#example-tab-guide" type="button" role="tab"
                                            aria-controls="example-tab-guide"
                                            aria-selected="false"> {{trans('setting.RegistrationGuide')}}
                                    </button>
                                </li>
                            @endif
                        </ul>
                        <div class="tab-content mt-5">
                            @if(tenant('id') == null)
                                <div id="example-tab-3" class="tab-pane leading-relaxed " role="tabpanel"
                                     aria-labelledby="example-3-tab">
                                    {{--{{dd($data)}}--}}
                                    <div class="grid grid-cols-6 gap-6 mt-5">

                                        <div class="col-span-6">
                                            <div class="box">
                                                <div
                                                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                                                    <h2 class="font-medium text-base mr-auto">
                                                        {{trans('setting.aboutUsArabic')}}
                                                    </h2>

                                                </div>
                                                <div class="p-5" id="classic-editor">
                                                    <div class="preview">
                                                    <textarea name="about_ar" class="editor">
                                                       {{$data['about_ar']}}
                                                    </textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-4"/>

                                        <div class="col-span-6">
                                            <div class="box">
                                                <div
                                                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                                                    <h2 class="font-medium text-base mr-auto">
                                                        {{trans('setting.AboutUsEnglish')}}
                                                    </h2>

                                                </div>
                                                <div class="p-5" id="classic-editor">
                                                    <div class="preview">
                                                    <textarea name="about_en" class="editor">
                                                       {{$data['about_en']}}
                                                    </textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-4"/>

                                        <div class="col-span-6">
                                            <div class="box">
                                                <div
                                                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                                                    <h2 class="font-medium text-base mr-auto">
                                                        {{trans('setting.TermsArabic')}}
                                                    </h2>

                                                </div>
                                                <div class="p-5" id="classic-editor">
                                                    <div class="preview">
                                                    <textarea name="terms_ar" class="editor">
                                                        {{$data['terms_ar']}}
                                                    </textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-4"/>


                                        <div class="col-span-6">
                                            <div class="box">
                                                <div
                                                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                                                    <h2 class="font-medium text-base mr-auto">
                                                        {{trans('setting.TermsEnglish')}}
                                                    </h2>

                                                </div>
                                                <div class="p-5" id="classic-editor">
                                                    <div class="preview">
                                                    <textarea name="terms_en" class="editor">
                                                      {{$data['terms_en']}}
                                                    </textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if(tenant('id') == null)

                                <div id="example-tab-guide" class="tab-pane leading-relaxed" role="tabpanel"
                                     aria-labelledby="example-3-tab">
                                    <div class="grid grid-cols-12 gap-4">


                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.accountTypeAr') }}</label>
                                            <div class="preview">
                                                    <textarea name="account_type_ar" class="editor">
                                                      {{$data['account_type_ar'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('account_type_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.accountTypeEn') }}</label>
                                            <div class="preview">
                                                    <textarea name="account_type_en" class="editor">
                                                      {{$data['account_type_en'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('account_type_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.OrganizationDetailsAr') }}</label>
                                            <div class="preview">
                                                    <textarea name="organization_details_ar" class="editor">
                                                      {{$data['organization_details_ar'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('organization_details_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.OrganizationDetailsEn') }}</label>
                                            <div class="preview">
                                                    <textarea name="organization_details_en" class="editor">
                                                      {{$data['organization_details_en'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('organization_details_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.ResponsibleInfoAr') }}</label>
                                            <div class="preview">
                                                    <textarea name="responsible_info_ar" class="editor">
                                                      {{$data['responsible_info_ar'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('responsible_info_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.ResponsibleInfoEn') }}</label>
                                            <div class="preview">
                                                    <textarea name="responsible_info_en" class="editor">
                                                      {{$data['responsible_info_en'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('responsible_info_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.AccountInfoAr') }}</label>
                                            <div class="preview">
                                                    <textarea name="account_info_ar" class="editor">
                                                      {{$data['account_info_ar'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('account_info_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('setting.AccountInfoEn') }}</label>
                                            <div class="preview">
                                                    <textarea name="account_info_en" class="editor">
                                                      {{$data['account_info_en'] ?? ""}}
                                                    </textarea>
                                            </div>
                                            @error('account_info_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>


                                    </div>


                                </div>
                            @endif
                            <div id="example-tab-4"
                                 class="tab-pane leading-relaxed @if(tenant('id') != null)active @endif "
                                 role="tabpanel"
                                 aria-labelledby="example-4-tab">

                                <div class="grid grid-cols-12 gap-4">
                                    @if(tenant('id') == null)
                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="tax_number">{{ trans('general.tax_number') }}</label>
                                            <input class="form-control @error('tax_number') border-danger @enderror "
                                                   id="tax_number"
                                                   type="text" name="tax_number"
                                                   placeholder="{{ trans('general.enter') }} {{ trans('general.tax_number') }} .."
                                                   value="{{$data['tax_number']}}">

                                            @error('tax_number')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>


                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="vat">{{ trans('general.vat') }}</label>
                                            <input class="form-control @error('vat') border-danger @enderror "
                                                   id="vat"
                                                   type="text" name="vat"
                                                   placeholder="{{ trans('general.enter') }} {{ trans('general.vat') }} .."
                                                   value="{{$data['vat']}}">

                                            @error('vat')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="activateSubscription">{{ trans('general.activateSubscription') }}</label>
                                            <br>
                                            <input type="radio" value="1" name="activateSubscription"
                                                   @if(isset($data['activateSubscription']) && $data['activateSubscription'] == 1) checked @endif> {{trans('general.activate')}}
                                            <br>

                                            <input type="radio" value="0" name="activateSubscription"
                                                   @if(isset($data['activateSubscription']) && $data['activateSubscription'] == 0) checked @endif>{{trans('general.deActivate')}}
                                            @error('vat')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                    @else

                                        <div class="col-span-12">
                                            <label class="form-label"
                                                   for="attend_area">{{ trans('general.attendAreaByMeter') }}</label>
                                            <input class="form-control @error('attend_area') border-danger @enderror "
                                                   id="attend_area"
                                                   type="number" name="attend_area"
                                                   placeholder="{{ trans('general.enter') }} {{ trans('general.attend_area') }} .."
                                                   value="{{$data['attend_area'] ?? 100}}">

                                            @error('attend_area')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="attend_area">{{ trans('general.definitionOfEmployeeAr') }}</label>
                                            <input
                                                class="form-control @error('definition_employee_ar') border-danger @enderror "
                                                id="definition_employee_ar"
                                                type="text" name="definition_employee_ar"
                                                placeholder="{{ trans('general.enter') }} {{ trans('general.definitionOfEmployeeAr') }} .."
                                                value="{{$data['definition_employee_ar'] ?? 'الموظف'}}">

                                            @error('definition_employee_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="attend_area">{{ trans('general.definitionOfEmployeeEn') }}</label>
                                            <input
                                                class="form-control @error('definition_employee_en') border-danger @enderror "
                                                id="definition_employee_en"
                                                type="text" name="definition_employee_en"
                                                placeholder="{{ trans('general.enter') }} {{ trans('general.definitionOfEmployeeEn') }} .."
                                                value="{{$data['definition_employee_en'] ?? 'Employee'}}">

                                            @error('definition_employee_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="attend_area">{{ trans('general.definitionOfModeratorAr') }}</label>
                                            <input
                                                class="form-control @error('definition_moderator_ar') border-danger @enderror "
                                                id="definition_moderator_ar"
                                                type="text" name="definition_moderator_ar"
                                                placeholder="{{ trans('general.enter') }} {{ trans('general.definitionOfModeratorAr') }} .."
                                                value="{{$data['definition_moderator_ar'] ?? 'المشرف'}}">

                                            @error('definition_moderator_ar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="col-span-6">
                                            <label class="form-label"
                                                   for="attend_area">{{ trans('general.definitionOfModeratorEn') }}</label>
                                            <input
                                                class="form-control @error('definition_moderator_en') border-danger @enderror "
                                                id="definition_moderator_ar"
                                                type="text" name="definition_moderator_en"
                                                placeholder="{{ trans('general.enter') }} {{ trans('general.definitionOfModeratorEn') }} .."
                                                value="{{$data['definition_moderator_en'] ?? 'Moderator'}}">

                                            @error('definition_moderator_en')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                    @endif


                                </div>


                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- END: Boxed Tab -->

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i data-lucide="save"
                                                                 class="w-4 h-4 mr-2"></i> {{ trans('general.save') }}
                </button>
            </div>
        </form>
    </div>
    {{--{{dd(assets_url('js/ckeditor-classic.js'))}}--}}
@endsection

@section('scripts')
    <script>


    </script>
    <script src="{{assets_url('js/ckeditor-classic.js')}}"></script>
@endsection
