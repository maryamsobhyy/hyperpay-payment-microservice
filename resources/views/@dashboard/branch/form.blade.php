<div class="grid grid-cols-12 gap-4">
    {{--{{dd($organizations)}}--}}

    @if(tenant('id') == null)

        <div class="mb-3 col-span-4">
            <label for="organization_uuid" class="form-label">{{ trans('branch.organization') }}</label>
            <select name="organization_uuid"
                    class=" w-full form-control @error('organization_uuid') border-danger @enderror"
                    id="organization_uuid">
                <option value="">{{trans('general.select')}}</option>

                @foreach($organizations as $organization)
                    <option
                        @if(isset($branch) && $branch['data']['branch']->organization_id == $organization->id) selected
                        @endif
                        value="{{ $organization->uuid }}">{{ getTrans($organization->name, lang()) }}</option>
                @endforeach
            </select>

            @error('organization_uuid')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>

    @else

        <input type="hidden" name="organization_uuid" value="{{\App\Models\Organization::first()->uuid}}">

    @endif


    <div class="col-span-6">
        <label class="form-label" for="name">{{ trans('branch.name') }} </label>
        <input class="form-control @error('name') border-danger @enderror "
               id="name"
               type="text" name="name"
               placeholder="{{ trans('general.enter') }} {{ trans('branch.name') }}"
               value="{{isset($branch['data']['branch']) ?  $branch['data']['branch']->name : ""}}">

        @error('name')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class="col-span-4">
        <label for="" class="form-label">{{ trans('branch.branch_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active"
                       @if(isset($branch['data']['branch'])  && $branch['data']['branch']->is_active == 1) checked
                       @endif class="form-check-input" value="1" type="checkbox">
                <label class="form-check-label" for="is_active">{{trans('general.active')}}</label>
            </div>
        </div>

        @error('is_active')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div
        class="col-span-12">
        <h2 class="font-medium text-base mr-auto">
            <i data-lucide="plus-square" class="w-5 h-5 inline-block"></i>
            {{ trans('general.locationDetails') }}
        </h2>
    </div>

    {{--{{dd($branch['data']['branch']->address->city_id)}}--}}
    <div class="mb-3 col-span-6">
        <label for="branch_city"
               class="form-label">{{ trans('general.Areas') }}</label>
        <select name="branch_city"
                class="tom-select w-full form-control @error('branch_city') border-danger @enderror"
                id="branch_city" onchange="getAreas()">
            <option value="">{{trans('general.select')}}</option>
            @foreach($cities as $city)
                <option
                    @if( isset($branch) && $branch['data']['branch']->address->city_id == $city->id) selected
                    @endif value="{{ $city->uuid }}">{{ getTrans($city->display_name, lang()) }}</option>
            @endforeach
        </select>

        @error('branch_city')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="mb-3 col-span-6">
        <label for="branch_area"
               class="form-label">{{ trans('general.Cities') }}</label>
        <select name="branch_area"
                class="form-control @error('branch_area') border-danger @enderror"
                id="branch_areas">
            <option value="">{{trans('general.select')}}</option>
            @if( isset($branch))
                @foreach($areas as $area)
                    <option
                        @if( isset($branch) && $branch['data']['branch']->address->area_id == $area->id) selected
                        @endif value="{{ $area->uuid }}">{{ getTrans($area->display_name, lang()) }}</option>
                @endforeach
            @endif
        </select>

        @error('branch_area')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


{{--    <div class="col-span-4">--}}
{{--        <label for=""--}}
{{--               class="form-label">{{ trans('location.location_status') }}</label>--}}

{{--        <div class="mt-2">--}}
{{--            <div class="form-check form-switch">--}}
{{--                <input id="is_active" name="location_is_active"--}}
{{--                       @if(   isset($branch['data']['branch']) && $branch['data']['branch']->address->is_active == 1) checked--}}
{{--                       @endif class="form-check-input" value="1" type="checkbox">--}}
{{--                <label class="form-check-label" for="location_is_active">Active</label>--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        @error('location_is_active')--}}
{{--        <div class="text-danger mt-2">--}}
{{--            {{ $message }}--}}
{{--        </div>--}}
{{--        @enderror--}}
{{--    </div>--}}


    <div class="col-span-6">
        <label class="form-label"
               for="Latitude">{{ trans('location.Latitude') }}

            <!-- Button trigger modal -->
            <a href="#" data-tw-toggle="modal" data-tw-target="#medium-modal-size-preview">
                {{trans('general.Show map')}}
            </a>

            <input class="form-control @error('lat') border-danger @enderror "
                   id="lat"
                   type="text" name="lat"
                   placeholder="{{ trans('general.enter') }} {{ trans('branch.lat') }}  .."
                   value="{{isset($branch['data']['branch']) ?  $branch['data']['branch']->address->lat : ""}}">


            @error('lat')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-span-6">
        <label class="form-label"
               for="Latitude">{{ trans('location.longitude') }}
            <input class="form-control @error('long') border-danger @enderror "
                   id="long"
                   type="text" name="long"
                   placeholder="{{ trans('general.enter') }} {{ trans('branch.long') }}"
                   value="{{isset($branch['data']['branch']) ?  $branch['data']['branch']->address->long : ""}}">


            @error('lat')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<div id="medium-modal-size-preview" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{trans('general.selectLocation')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" id="map" style="min-height: 300px">

            </div>
            <div class="row">
                <div class="col-md-10">
                    <input type="text" class="form-control" onkeydown="handleKeyPress(event)" id="address"
                           placeholder="{{trans('admin.enterYourAddress')}}">
                </div>
            </div>
            <div class="modal-footer" style="direction: ltr;">
                <button type="button" class="btn btn-secondary" data-tw-dismiss="modal">{{trans('general.close')}}</button>
                <button type="button" class="btn btn-success"
                        onclick="navigateToCurrentLocation()">{{trans('admin.useMyLocation')}}</button>
                {{--                <button type="button" class="btn btn-primary">Send message</button>--}}
            </div>
        </div>
    </div>
</div>
