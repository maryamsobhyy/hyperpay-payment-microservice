<div class="grid grid-cols-12 gap-4">

    <div class="mb-3 col-span-4">
        <label for="branch_uuid" class="form-label">{{ trans('group.branch') }}</label>
        <select name="branch_uuid" class="tom-select w-full form-control @error('branch_uuid') border-danger @enderror" required id="branch_uuid">
            @foreach($branches as $branch)
                <option @if(isset($group['data']['group']) && $group['data']['group']->branch_id == $branch->id) selected @endif value="{{ $branch->uuid }}">{{ getTrans($branch->name, lang()) }}</option>
            @endforeach
        </select>

        @error('group_type_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


        <div class="col-span-4">
            <label class="form-label" for="name">{{ trans('group.name') }}</label>
            <input class="form-control @error('name') border-danger @enderror "
                   id="name"
                   type="text" name="name"
                   placeholder="{{ trans('general.enter') }} {{ trans('group.name') }} " value="{{isset($group['data']['group']) ? $group['data']['group']->name : '' }}">

            @error('name')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>



        <div class="col-span-4">
            <label class="form-label" for="details">{{ trans('group.details') }} </label>
            <input class="form-control @error('details') border-danger @enderror "
                   id="details"
                   type="text" name="details"
                   placeholder="{{ trans('general.enter') }} {{ trans('group.details') }} " value="{{isset($group['data']['group']) ? $group['data']['group']->details : '' }}">

            @error('details')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>

    <div class="col-span-4">
        <label for="group_moderators_uuid"
               class="form-label">{{ trans('group.group_moderators') }}</label>
        <select name="group_moderators_uuid[]"
                class="tom-select w-full form-control @error('group_moderators_uuid') border-danger @enderror"
                id="group_moderators_uuid" multiple>
            @foreach($moderators as $moderator)
                <option
                    @if( isset($group) && in_array(  $moderator->id,$group['data']['group']->moderators()->pluck('moderator_id')->toArray())) selected
                    @endif value="{{ $moderator->uuid }}">{{ $moderator->name }}</option>
            @endforeach
        </select>

        @error('group_moderators_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror

    </div>

{{--{{dd($group['data']['group']->employees()->pluck('employee_id')->toArray(),$employees)}}--}}
    <div class="col-span-4">
        <label for="group_employees_uuid"
               class="form-label">{{ trans('group.group_employees') }}</label>
        <select name="group_employees_uuid[]"
                class="tom-select w-full form-control @error('group_employees_uuid') border-danger @enderror"
                id="group_employees_uuid" multiple>
            @foreach($employees as $employee)

                <option
                    @if( isset($group) && in_array(  $employee->id,$group['data']['group']->employees()->pluck('employee_id')->toArray())) selected
                    @endif value="{{ $employee->uuid }}">{{ $employee->name }}</option>
            @endforeach
        </select>

        @error('group_employees_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror

    </div>



    <div class="col-span-4">
        <label for="" class="form-label">{{ trans('general.group_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active" @if(isset($group['data']['group']) && $group['data']['group']->is_active == 1) checked @endif class="form-check-input" value="1" type="checkbox">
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
