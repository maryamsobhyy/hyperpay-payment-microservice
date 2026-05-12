<div class="mb-3 col-span-4">
    <label for="branch_area"
           class="form-label">{{ trans('organization.city') }}</label>
    <select name="branch_area"
            class="tom-select w-full form-control @error('branch_area') border-danger @enderror"
            required id="branch_areas">
        <option value="">{{trans('general.select')}}</option>
        @foreach($areas as $area)
            <option
                @if( isset($branch) && $branch['data']['branch']->area_id == $area->id) selected
                @endif value="{{ $area->uuid }}">{{ getTrans($area->display_name, lang()) }}</option>
        @endforeach
    </select>

    @error('branch_area')
    <div class="text-danger mt-2">
        {{ $message }}
    </div>
    @enderror
</div>
