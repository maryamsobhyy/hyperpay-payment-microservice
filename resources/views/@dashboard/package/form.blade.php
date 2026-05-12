<div class="grid grid-cols-12 gap-4">

    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="package_life_time_uuid" class="form-label">{{ trans('package.package_life_time') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="package_life_time_uuid"
                class="tom-select w-full form-control @error('package_life_time_uuid') border-danger @enderror" required
                id="package_life_time_uuid">
            @foreach($package_life_times as $time)
                <option @if(isset($package['data']['package']) && $package['data']['package']->lookup_package_life_time_id == $time->id) selected
                        @endif value="{{ $time->uuid }}">{{ getTrans($time->display_name, lang()) }}</option>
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
            <span class="asterisk" style="color: red;"> * </span>
            <input class="form-control @error('name_'.$lang) border-danger @enderror "
                   id="name_{{ $lang }}"
                   type="text" name="name_{{ $lang }}"
                   placeholder="{{ trans('general.enter') }} {{ trans('package.name') }} {{ $lang }} .."
                   value="{{ old('name_'.$lang,isset($package['data']['package']) ? getTrans($package['data']['package']->name, $lang) : "") }}">

            @error('name_'.$lang)
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>
    @endforeach


    @foreach(langs() as $lang)
        <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
            <label class="form-label" for="detail_{{ $lang }}">{{ trans('package.detail') }} ({{ $lang }})</label>

            <span class="asterisk" style="color: red;"> * </span>
            <textarea name="detail_{{$lang}}"
                      class="form-control @error('detail_'.$lang) border-danger @enderror ">{{  old('detail_'.$lang,isset($package['data']['package']) ?  getTrans($package['data']['package']->detail, $lang)  : "")}}</textarea>


            @error('detail_'.$lang)
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>
    @endforeach

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="number_of_users" class="form-label">{{ trans('package.number_of_users') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="number_of_users" name="number_of_users" type="number"
               class="form-control @error('number_of_users') border-danger @enderror"
               placeholder="{{ trans('package.enter_number_of_users') }}"
               value="{{ old('number_of_users', isset($package['data']['package']) ?  $package['data']['package']->number_of_users : "") }}" required>
        @error('number_of_users')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="price" class="form-label">{{ trans('package.price') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="price" name="price" type="text" class="form-control @error('price') border-danger @enderror"
               placeholder="{{ trans('package.enter_price') }}" value="{{ old('price', isset($package['data']['package']) ? $package['data']['package']->price : '') }}"
               required>
        @error('price')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="days" class="form-label">{{ trans('package.days') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="days" name="days" type="text" class="form-control @error('days') border-danger @enderror"
               placeholder="{{ trans('package.enter_days') }}" value="{{ old('days' , isset($package['data']['package']) ? $package['data']['package']->days : '') }}" required>
        @error('days')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="" class="form-label">{{ trans('package.package_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active" @if(isset($package['data']['package']) && $package['data']['package']->is_active == 1) checked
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
