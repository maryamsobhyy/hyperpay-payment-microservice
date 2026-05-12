@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('address.title') }}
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
                                           href="{{ route('address.index') }}">{{ trans('general.Address') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Edit') }}</li>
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
                        <i data-lucide="edit" class="w-5 h-5 inline-block"></i> {{ trans('package.Edit_Address') }}
                    </h2>
                </div>
                <div class="p-5">
                    <div class="preview mb-4">
                        <form action="{{ route('address.update', [$address['data']['address']->uuid]) }}" method="post"
                              enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="grid grid-cols-12 gap-4">

                                <div class="mb-3 col-span-6">
                                    <label for="select_for"
                                           class="form-label">{{ trans('location.SelectFor') }}</label>
                                    <select name="select_for"
                                            class="tom-select w-full form-control @error('select_for') border-danger @enderror"
                                            required id="select_for">
                                        <option disabled selected> {{ trans('location.select_for') }} </option>
                                        <option
                                            {{$addressable_model == 'Organization' ? "selected" :''}}           value="Organization">{{trans('location.organization')}}</option>
                                        <option
                                            {{$addressable_model == 'OrganizationGroup' ? "selected" :''}}              value="OrganizationGroup">{{trans('location.group')}}</option>
                                        <option
                                            {{$addressable_model == 'Branch' ? "selected" :''}}
                                            value="Branch">{{trans('location.branch')}}</option>

                                    </select>

                                    @error('organization_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                <div class="mb-3 col-span-6" id="organization_loop"
                                     @if($addressable_model == 'Organization') style="display: table"
                                     @else  style="display: none" @endif>
                                    <label for="select_for"
                                           class="form-label">{{ trans('location.organizations') }}</label>
                                    <select name="organization_uuid"
                                            class="tom-select w-full form-control @error('organization_uuid') border-danger @enderror"
                                            id="organizations">
                                        <option disabled selected>{{trans('location.selectOrganization')}}</option>
                                        @foreach($organizations  as $organization)
                                            <option
                                                {{$address['data']['address']->addressable_id == $organization->id ? "selected" : ''}}          value="{{$organization->uuid}}">{{getTrans($organization->name,lang())}}</option>

                                        @endforeach

                                    </select>

                                    @error('organization_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3 col-span-6" id="branch_loop"
                                     @if($addressable_model == 'Branch') style="display: table"
                                     @else  style="display: none" @endif>
                                    <label for="branches"
                                           class="form-label">{{ trans('location.branches') }}</label>
                                    <select name="branch_uuid"
                                            class="tom-select w-full form-control @error('branch_uuid') border-danger @enderror"
                                            id="branches">
                                        <option disabled selected>{{trans('location.selectBranch')}}</option>

                                        @foreach($branches as $branch)
                                            <option
                                                {{$address['data']['address']->addressable_id == $branch->id ? "selected" : ''}}            value="{{$branch->uuid}}">{{getTrans($branch->name,lang())}}</option>

                                        @endforeach

                                    </select>

                                    @error('organization_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-span-6" id="group_loop"
                                     @if($addressable_model == 'OrganizationGroup') style="display: table"
                                     @else  style="display: none" @endif>
                                    <label for="groups"
                                           class="form-label">{{ trans('location.groups') }}</label>
                                    <select name="group_uuid"
                                            class="tom-select w-full form-control @error('group_uuid') border-danger @enderror"
                                            id="groups">
                                        <option disabled selected>{{trans('location.selectGroup')}}</option>

                                        @foreach($groups  as $group)
                                            <option
                                                {{$address['data']['address']->addressable_id == $group->id ? "selected" : ''}}                 value="{{$group->uuid}}">{{getTrans($group->name,lang())}}</option>

                                        @endforeach

                                    </select>

                                    @error('organization_uuid')
                                    <div class="text-danger mt-2">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                @foreach(langs() as $lang)
                                    <div class="col-span-6">
                                        <label class="form-label" for="name_{{ $lang }}">{{ trans('location.name') }}
                                            ({{ $lang }})</label>
                                        <input class="form-control @error('name_'.$lang) border-danger @enderror "
                                               id="name_{{ $lang }}"
                                               type="text" name="name_{{ $lang }}"
                                               required
                                               placeholder="{{ trans('general.enter') }} {{ trans('location.name') }} {{ $lang }} .."
                                               value="{{ getTrans($address['data']['address']->name,$lang) }}">
                                        @error('name_'.$lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach
                                @foreach(langs() as $lang)
                                    <div class="col-span-6">
                                        <label class="form-label"
                                               for="name_{{ $lang }}">{{ trans('location.description') }}
                                            ({{ $lang }})</label>

                                        <textarea
                                            class="form-control @error('description' . $lang) border-danger @enderror "
                                            id="description{{ $lang }}" type="text"
                                            required name="description_{{ $lang }}"
                                            placeholder="{{ trans('general.enter') }} {{ trans('location.description') }} {{ $lang }} ..">{{ getTrans($address['data']['address']->description,$lang) }}</textarea>

                                        @error('description_' . $lang)
                                        <div class="text-danger mt-2">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                @endforeach


                                <div class="col-span-4">
                                    <label for="" class="form-label">{{ trans('package.package_status') }}</label>

                                    <div class="mt-2">
                                        <div class="form-check form-switch">
                                            <input id="is_active" name="is_active"
                                                   @if($address['data']['address']->is_active == 1) checked
                                                   @endif class="form-check-input" value="1" type="checkbox">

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
        $("#select_for").on('change', function () {
            var select_for = $("#select_for").val();

            if (select_for === "Organization") {
                console.log(select_for);
                $("#branch_loop").hide();
                $("#group_loop").hide();
                $("#organization_loop").show();
            } else if (select_for === "OrganizationGroup") {
                $("#branch_loop").hide();
                $("#group_loop").show();
                $("#organization_loop").hide();
            } else if (select_for === "Branch") {
                $("#branch_loop").show();
                $("#group_loop").hide();
                $("#organization_loop").hide();
            }
        });
    </script>

@endsection
