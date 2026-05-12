<div class="grid grid-cols-12 gap-4">

    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="organization_type_uuid"
               class="form-label">{{ trans('organization.organization_type') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="organization_type_uuid"
                class=" tom-select w-full form-control @error('organization_type_uuid') border-danger @enderror"
                required id="organization_type_uuid">
            @foreach($organization_types as $type)
                <option
                        @if( isset($organization) && $organization['data']['organization']->lookup_organization_type_id == $type->id) selected
                        @endif value="{{ $type->uuid }}">{{ getTrans($type->display_name, lang()) }}</option>
            @endforeach
        </select>

        @error('organization_type_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label class="form-label"
               for="name">{{ trans('organization.name') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input class="form-control @error('name') border-danger @enderror "
               id="name"
               type="text" name="name"
               placeholder="{{ trans('general.enter') }} {{ trans('organization.name') }} .."
               value="{{old('name', isset($organization) ? $organization['data']['organization']->name : "")}}">

        @error('name')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label class="form-label"
               for="name">{{ trans('organization.owner_name') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input class="form-control @error('owner_name') border-danger @enderror "
               id="owner_name"
               type="text" name="owner_name"
               placeholder="{{ trans('general.enter') }} {{ trans('organization.owner_name') }} .."
               value="{{old('owner_name', isset($organization) ? $organization['data']['organization']->owner_name : "")}}">

        @error('owner_name')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="code" class="form-label">{{ trans('organization.code') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="code" name="code" type="text"
               class="form-control @error('code') border-danger @enderror"
               placeholder="{{ trans('organization.enter_code') }}"
               value="{{old('code',isset($organization) ? $organization['data']['organization']->code : "") }}"
               required>
        @error('code')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="country_code" class="form-label">{{ trans('organization.country_code') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="country_code_uuid"
                class="tom-select w-full form-control @error('country_code') border-danger @enderror"
                required id="country_code">
            @foreach($country_code as $code)
                <option
                        @if( isset($organization) && $organization['data']['organization']->lookup_organization_type_id == $code->id) selected
                        @endif value="{{ $code->uuid }}">{{ getTrans($code->display_name, lang()) }}</option>
            @endforeach
        </select>
        @error('country_code_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="phone" class="form-label">{{ trans('organization.phone') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="phone" name="phone" type="text"
               class="form-control @error('phone') border-danger @enderror"
               placeholder="{{ trans('organization.enter_phone') }}"
               value="{{ old('phone',isset($organization) ? $organization['data']['organization']->phone : "")}}"
               required>
        @error('phone')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="email" class="form-label">{{ trans('organization.email') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="email" name="email" type="email"
               class="form-control @error('email') border-danger @enderror"
               placeholder="{{ trans('organization.enter_email') }}"
               value="{{old('email',isset($organization) ? $organization['data']['organization']->email : "")}}"
               required>
        @error('email')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    @if(tenant('id') == null)
        <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
            <label for="password"
                   class="form-label">{{ trans('organization.password') }}</label>
            <span class="asterisk" style="color: red;"> * </span>
            <input id="password" name="password" type="password"
                   class="form-control @error('password') border-danger @enderror"
                   placeholder="{{ trans('organization.enter_password') }}"
            >
            @error('password')
            <div class="text-danger mt-2">
                {{ $message }}
            </div>
            @enderror
        </div>
    @endif
    {{--{{dd($organization['data']['organization']->organizationActivities()->pluck('activity_id')->toArray())}}--}}
    <div class="mb-3  col-span-12 sm:col-span-6 xl:col-span-4">
        <label for="organization_activity_uuid"
               class="form-label">{{ trans('organization.organization_activity') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <select name="organization_activity_uuid[]"
                class="tom-select w-full form-control @error('organization_activity_uuid') border-danger @enderror"
                id="organization_activity_uuid" multiple>
            @foreach($organization_activities as $type)
                <option
                        @if( isset($organization) && in_array(  $type->id,$organization['data']['organization']->organizationActivities()->pluck('activity_id')->toArray())) selected
                        @endif value="{{ $type->uuid }}">{{ getTrans($type->display_name, lang()) }}</option>
            @endforeach
        </select>

        @error('organization_activity_uuid')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4" id="comm_register"
         @if(isset($organization) && !in_array($organization['data']['organization']->organizationType->uuid,json_decode($org_types_commercial)))style="display: none"@endif>
        <label for="phone" class="form-label">{{ trans('organization.commercial_registration_no') }}</label>
        <span class="asterisk" style="color: red;"> * </span>
        <input id="commercial_registration_no" name="commercial_registration_no" type="text"
               class="form-control @error('commercial_registration_no') border-danger @enderror"
               placeholder="{{ trans('organization.enter_commercial_registration_no') }}"
               value="{{ old('commercial_registration_no',isset($organization) ? $organization['data']['organization']->commercial_registration_no : "")}}">
        @error('commercial_registration_no')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    {{--    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">--}}
    {{--        <label class="form-label" for="logo">{{ trans('organization.logo') }} </label>--}}
    {{--        <input class="form-control @error('logo') border-danger @enderror "--}}
    {{--               id="logo" type="file" name="logo">--}}

    {{--        @error('image')--}}
    {{--        <div class="text-danger mt-2">--}}
    {{--            {{ $message }}--}}
    {{--        </div>--}}
    {{--        @enderror--}}
    {{--    </div>--}}


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label class="form-label" for="image">{{ trans('organization.logo') }} </label>
        <div class="form-t-input-upload  logo">
            <p>{{ trans('organization.logo') }} </p>

            <button type="button">
                <!-- <input type="file" onchange="loadFile11(event)" id="inpFile11" name="image"> -->
                <input
                        class="form-control fileinput @error('logo') border-danger @enderror "
                        id="image" type="file" name="logo">
                {{trans('general.upload')}}
            </button>
        </div>

        @error('logo')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>

    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label class="form-label" for="image">{{ trans('organization.commercial_file') }} </label>
        <div class="form-t-input-upload commercial_file">
            <p>{{trans('general.upload')}}</p>

            <button type="button">
                <!-- <input type="file" onchange="loadFile11(event)" id="inpFile11" name="image"> -->
                <input
                        class="form-control fileinput2 @error('commercial_file') border-danger @enderror "
                        id="commercial_file" type="file" name="commercial_file">
                Choose
            </button>
        </div>

        @error('commercial_file')
        <div class="text-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>


    <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
        <label for=""
               class="form-label">{{ trans('organization.organization_status') }}</label>

        <div class="mt-2">
            <div class="form-check form-switch" style="display: block">
                <input id="is_active" name="is_active"
                       @if(isset($organization) && $organization['data']['organization']->is_active == 1) checked
                       @endif class="form-check-input" value="1" type="checkbox">
                <label class="form-check-label" for="is_active">Active</label>
            </div>
        </div>

        @error('is_active')
        <div class="text-danger mt-2">
            {{--            {{ $message }}--}}
        </div>
        @enderror
    </div>


</div>




@section('scripts')

    <script>

        var loadFile2 = function (event) {
            var output = document.getElementById('output2');
            // output.html(`<div>  bla</div>`);
            output.innerText = event.target.files[0].name;
            // output.onload = function() {
            //     URL.revokeObjectURL(output.html) // free memory
            // }
        };

        var loadFile = function (event) {
            var output = document.getElementById('output');
            // output.html(`<div>  bla</div>`);
            output.innerText = event.target.files[0].name;
            // output.onload = function() {
            //     URL.revokeObjectURL(output.html) // free memory
            // }
        };

        $('.fileinput').change(function () {
            var filename = $(this).val().split('\\').pop();
            $('.logo p').html(filename);
        });


        $('.fileinput2').change(function () {
            var filename = $(this).val().split('\\').pop();
            $('.commercial_file p').html(filename);
        });

        $('#organization_type_uuid').on('change', function () {
            let org_types_commercial = {!! $org_types_commercial !!};
            let selected =  $('#organization_type_uuid').val();

            if($.inArray(selected, org_types_commercial) !== -1 ){
                console.log(selected, org_types_commercial,5);
               $('#comm_register').show();
            }else{
                console.log(selected, org_types_commercial,4);
                $('#comm_register').hide();
            }


        })
        {{--function checkCommercial()--}}
        {{--{--}}
        {{--   let org_types_commercial  = "{!! json_encode($org_types_commercial) !!}";--}}
        {{--   let selected =  $('#organization_type_uuid').val()--}}


        {{--    console.log(selected,org_types_commercial);--}}
        {{--}--}}
        // var unLoadFile = function(event) {
        //     let inpFile = $('#inpFile');
        //     var output = document.getElementById('output');
        //     output.src = '';
        //     output.onload = function() {
        //         URL.revokeObjectURL(output.src) // free memory
        //         inpFile.attr('value', "");
        //     }
        // };
    </script>

@endsection
