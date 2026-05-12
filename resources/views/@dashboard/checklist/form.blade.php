<div class="grid grid-cols-12 gap-4">



    <div class="col-span-6">
        <label class="form-label" for="title">{{ trans('checklist.title') }}</label>
        <input class="form-control @error('name') border-danger @enderror "
               id="title"
               type="text" name="title"
               placeholder="{{ trans('general.enter') }} {{ trans('entity.name') }} "
               value="{{isset($checklist['data']['checklist']) ? $checklist['data']['checklist']->title : '' }}">

        @error('title')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>




    <div class="col-span-6">
        <label for="" class="form-label">{{ trans('entity.entity_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch">
                <input id="is_active" name="active"
                       @if(isset($checklist['data']['checklist']) && $checklist['data']['checklist']->active == 1) checked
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
