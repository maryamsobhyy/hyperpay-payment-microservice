<div class="grid grid-cols-12 gap-4">

    <div class="mb-3 col-span-4">
        <label for="branch_uuid" class="form-label">{{ trans('entity.branch') }}</label>
        <select name="branch_uuid" class="tom-select w-full form-control @error('branch_uuid') border-danger @enderror" required id="branch_uuid">
            @foreach($branches as $branch)
                <option @if(isset($entity['data']['entity']) && $entity['data']['entity']->branch_id == $branch->id) selected @endif value="{{ $branch->uuid }}">{{ getTrans($branch->name, lang()) }}</option>
            @endforeach
        </select>

        @error('entity_type_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


        <div class="col-span-4">
            <label class="form-label" for="name">{{ trans('entity.name') }}</label>
            <input class="form-control @error('name') border-danger @enderror "
                   id="name"
                   type="text" name="name"
                   placeholder="{{ trans('general.enter') }} {{ trans('entity.name') }} " value="{{isset($entity['data']['entity']) ? $entity['data']['entity']->name : '' }}">

            @error('name')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>



        <div class="col-span-4">
            <label class="form-label" for="details">{{ trans('entity.details') }} </label>
            <input class="form-control @error('details') border-danger @enderror "
                   id="details"
                   type="text" name="details"
                   placeholder="{{ trans('general.enter') }} {{ trans('entity.details') }} " value="{{isset($entity['data']['entity']) ? $entity['data']['entity']->details : '' }}">

            @error('details')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>

    <div class="col-span-2">
{{--        <div class="h-40 relative image-fit cursor-pointer zoom-in mx-auto">--}}
{{--            <img class="rounded-md"  alt="" src="{{isset($entity['data']['entity']) ? $entity['data']['entity']->image : '' }}">--}}
{{--            <div--}}
{{--                class="tooltip w-5 h-5 flex items-center justify-center absolute rounded-full text-white bg-danger right-0 top-0 -mr-2 -mt-2">--}}
{{--                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"--}}
{{--                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"--}}
{{--                     icon-name="x" data-lucide="x" class="lucide lucide-x w-4 h-4">--}}
{{--                    <line x1="18" y1="6" x2="6" y2="18"></line>--}}
{{--                    <line x1="6" y1="6" x2="18" y2="18"></line>--}}
{{--                </svg>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="mx-auto cursor-pointer relative mt-5">
            <button type="button" class="btn btn-primary w-full">Add Image</button>
            <input type="file" name="image" class="w-full h-full top-0 left-0 absolute opacity-0">
        </div>

    </div>



    <div class="col-span-4">
        <label for="" class="form-label">{{ trans('entity.entity_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active" @if(isset($entity['data']['entity']) && $entity['data']['entity']->is_active == 1) checked @endif class="form-check-input" value="1" type="checkbox">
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
