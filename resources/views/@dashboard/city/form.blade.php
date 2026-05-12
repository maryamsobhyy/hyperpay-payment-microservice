<div class="grid grid-cols-12 gap-4">


    <div class="col-span-4">
        <label for="name" class="form-label">{{ trans('city.name') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="name" name="name" type="text" class="form-control @error('name') border-danger @enderror"
               placeholder="{{ trans('city.enter_name') }}"
               value="{{isset($city['data']) ? $city['data']['city']->name : ''}}" required>
        @error('name')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    @foreach(langs() as $lang)
        <div class="col-span-4">
            <label class="form-label" for="display_name_{{ $lang }}">{{ trans('city.display_name') }} ({{ $lang }})</label>
            <span class="asterisk" style="color: red;"> * </span>
            <input class="form-control @error('display_name_'.$lang) border-danger @enderror "
                   id="display_name_{{ $lang }}"
                   type="text" name="display_name_{{ $lang }}"
                   placeholder="{{ trans('general.enter') }} {{ trans('city.display_name') }} {{ $lang }} .."
                   value="{{isset($city['data']) ? getTrans($city['data']['city']->display_name, $lang) : "" }}">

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
                       @if(isset($city['data']['city']) && $city['data']['city']->is_active == 1) checked
                       @endif  class="form-check-input" value="1" type="checkbox">
                <label class="form-check-label" for="is_active">{{trans('general.select')}}</label>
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

        var loadFile = function (event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function () {
                URL.revokeObjectURL(output.src) // free memory
            }
        };


        var unLoadFile = function (event) {
            let inpFile = $('#inpFile');
            var output = document.getElementById('output');
            output.src = '';
            output.onload = function () {
                URL.revokeObjectURL(output.src) // free memory
                inpFile.attr('value', "");
            }
        };
    </script>

@endsection
