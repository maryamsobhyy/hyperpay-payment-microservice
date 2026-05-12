<div class="grid grid-cols-12 gap-4">


    <div class="mb-3 col-span-4">
        <label for="city_uuid" class="form-label">{{ trans('general.Areas') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="city_uuid"
                class=" w-full form-control @error('city_uuid') border-danger @enderror"
                id="city_uuid">
            <option value="">{{trans('general.select')}}</option>

            @foreach($cities as $city)
                <option @if(isset($area) && $area['data']['area']->city_id == $city->id) selected @endif
                value="{{ $city->uuid }}">{{ getTrans($city->display_name, lang()) }}</option>
            @endforeach
        </select>

        @error('city_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class="col-span-4">
        <label for="name" class="form-label">{{ trans('area.name') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="name" name="name" type="text" class="form-control @error('name') border-danger @enderror"
               placeholder="{{ trans('area.enter_name') }}"
               value="{{isset($area['data']) ? $area['data']['area']->name : ''}}" required>
        @error('name')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    @foreach(langs() as $lang)
        <div class="col-span-4">
            <label class="form-label" for="display_name_{{ $lang }}">{{ trans('area.display_name') }} ({{ $lang }}
                )</label>
            <span class="asterisk" style="color: red;"> * </span>
            <input class="form-control @error('display_name_'.$lang) border-danger @enderror "
                   id="display_name_{{ $lang }}"
                   type="text" name="display_name_{{ $lang }}"
                   placeholder="{{ trans('general.enter') }} {{ trans('area.display_name') }} {{ $lang }} .."
                   value="{{isset($area['data']) ? getTrans($area['data']['area']->display_name, $lang) : "" }}">

            @error('display_name_'.$lang)
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>
    @endforeach

    <div class="col-span-4">
        <label for="" class="form-label">{{ trans('ad.ad_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active"
                       @if(isset($area['data']['area']) && $area['data']['area']->is_active == 1) checked
                       @endif  class="form-check-input" value="1" type="checkbox">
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




