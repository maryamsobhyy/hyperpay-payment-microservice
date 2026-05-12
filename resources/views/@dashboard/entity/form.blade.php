<div class="grid grid-cols-12 gap-4">

    <div class="mb-3 col-span-4">
        <label for="branch_uuid" class="form-label">{{ trans('entity.branch') }}</label>
        <select name="branch_uuid" class="tom-select w-full form-control @error('branch_uuid') border-danger @enderror"
                required id="branch_uuid">
            @foreach($branches as $branch)
                <option
                    @if(isset($entity['data']['entity']) && $entity['data']['entity']->branch_id == $branch->id) selected
                    @endif value="{{ $branch->uuid }}">{{ getTrans($branch->name, lang()) }}</option>
            @endforeach
        </select>

        @error('entity_type_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class="mb-3 col-span-4">
        <label for="entity_type_id" class="form-label">{{ trans('entity.entity_type') }}</label>
        <select name="entity_type_id" class="tom-select w-full form-control @error('entity_type_id') border-danger @enderror"
                required id="entity_type_id">



            @foreach(lookups('entity_types') as $type)
                <option
                    @if(isset($entity['data']['entity']) && $entity['data']['entity']->type_id == $type->id) selected
                    @endif value="{{ $type->id }}">{{ getTrans($type->name, lang()) }}</option>
            @endforeach

        </select>

        @error('entity_type_id')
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
               placeholder="{{ trans('general.enter') }} {{ trans('entity.name') }} "
               value="{{isset($entity['data']['entity']) ? $entity['data']['entity']->name : '' }}">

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
               placeholder="{{ trans('general.enter') }} {{ trans('entity.details') }} "
               value="{{isset($entity['data']['entity']) ? $entity['data']['entity']->details : '' }}">

        @error('details')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class="col-span-4">
        <label class="form-label" for="image">{{ trans('entity.image') }} </label>
        <div class="form-t-input-upload">
            <button type="button">
                <!-- <input type="file" onchange="loadFile11(event)" id="inpFile11" name="image"> -->
                <input
                    class="form-control fileinput @error('image') border-danger @enderror "
                    id="imageInput" type="file" name="image">
                {{trans('general.upload')}}            </button>
        </div>
        <div id="imagePreviewContainer">

            @if(isset($entity['data']['entity']) && $entity['data']['entity']->image)

                <img src="{{$entity['data']['entity']->image}}" style="width: 250px ; height: 200px">
            @endif
            <!-- Preview will be displayed here -->
        </div>

        @error('image')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class="col-span-4">
        <label for="" class="form-label">{{ trans('entity.entity_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="is_active"
                       @if(isset($entity['data']['entity']) && $entity['data']['entity']->is_active == 1) checked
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
</div>


@section('scripts')
    <script>


        $('.fileinput').change(function () {
            var filename = $(this).val().split('\\').pop();
            $('.form-t-input-upload p').html(filename);
        });
    </script>
@endsection
