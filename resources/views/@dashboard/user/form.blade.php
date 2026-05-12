<div class="flex flex-ar-reverse row" style="justify-content: space-between">
{{--    {{$user['data']['user']->image }}--}}
    <div class="col-12 col-lg-2" style="">
        <div class="border-2 border-dashed shadow-sm border-slate-200/60 dark:border-darkmode-400 rounded-md p-5">
            <div class="h-40 relative image-fit cursor-pointer zoom-in mx-auto">
                <img  id="output" class="rounded-md"  alt="" src="{{isset($user['data']) ? $user['data']['user']->image : assets_url('images/default.png')}}">
            </div>
            <div class="mx-auto cursor-pointer relative mt-5">
                <button type="button" class="btn btn-primary w-full">Change Photo</button>
                <input type="file" id="inpFile" onchange="loadFile(event)" name="image" class="w-full h-full top-0 left-0 absolute opacity-0">
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-10">

        <div class="grid grid-cols-12 gap-4">

                <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                    <label for="roles" class="form-label">{{ trans('user.roles') }}       </label>
                    <span class="asterisk" style="color: red;"> * </span>
                    <select name="roles[]" multiple
                            class="tom-select w-full form-control @error('roles') border-danger @enderror"
                            id="roles">
                        @foreach($roles as $role)
                            <option
                                @if(isset($user) && in_array($role->id, $user['data']['user']->roles()->pluck('roles.id')->toArray()) ) selected
                                @endif value="{{ $role->id }}">{{ str_well($role->name) }}</option>
                        @endforeach
                    </select>

                    @error('roles')
                    <div class="text-danger mt-2">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="type" class="form-label">{{ trans('user.type') }}
                    <span class="asterisk" style="color: red;"> * </span></label>
                <select name="is_supervisor"
                        class="tom-select w-full form-control @error('type') border-danger @enderror" required
                        id="is_supervisor">
                    <option disabled selected> {{trans('general.select')}} </option>
                    <option  {{ isset($user) && $user['data']['user']->is_supervisor == 1 ? 'selected' : ''  }}  value="1">{{trans('user.supervisor')}}</option>
                    <option  {{ isset($user) && !$user['data']['user']->is_supervisor == 0 ? 'selected' : ''  }} value="0">{{trans('user.admin')}}</option>

                </select>

                @error('is_supervisor')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>


            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="name" class="form-label">{{ trans('user.name') }}</label>
                <span class="asterisk" style="color: red;"> * </span>
                <input id="name" name="name" type="text"
                       class="form-control @error('name') border-danger @enderror"
                       placeholder="{{ trans('user.enter_name') }}"
                       value="{{ old('name',isset($user) ? $user['data']['user']->name : '' ) }}" required>
                @error('name')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="email" class="form-label">{{ trans('user.email') }}</label>
                <span class="asterisk" style="color: red;"> * </span>
                <input id="email" name="email" type="email"
                       class="form-control @error('email') border-danger @enderror"
                       placeholder="{{ trans('user.enter_email') }}"
                       value="{{ old('email',isset($user) ? $user['data']['user']->email : '' ) }}" required>
                @error('email')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="password" class="form-label">{{ trans('user.password') }}</label>
                <span class="asterisk" style="color: red;"> * </span>
                <input id="password" name="password" type="password"
                       class="form-control @error('password') border-danger @enderror"
                       placeholder="{{ trans('user.enter_password') }}" value="">
                @error('password')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="phone" class="form-label">{{ trans('user.phone') }}</label>
                <span class="asterisk" style="color: red;"> * </span>
                <input id="phone" name="phone" type="text" class="form-control @error('phone') border-danger @enderror"
                       placeholder="{{ trans('user.enter_phone') }}"
                       value="{{ old('phone',isset($user) ? $user['data']['user']->phone : '') }}" required>
                @error('phone')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="jop" class="form-label">{{ trans('user.jop') }}</label>
                <span class="asterisk" style="color: red;"> * </span>
              <select  required  class="form-control tom-select w-full @error('job_title_id') border-danger @enderror" name="job_title_id" id="job_title_id">
                  <option disabled selected>{{trans('general.select')}}</option>
                  @foreach($job_titles as $job_title)
                      <option {{ isset($user) && $user['data']['user']->job_title_id == $job_title->id ? 'selected' : '' }} value="{{$job_title->id}}">{{getTrans($job_title->display_name, lang())}}</option>
                  @endforeach
              </select>


                @error('job_title_id')
                <div class="text-danger mt-2">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class=" col-span-12 sm:col-span-6 xl:col-span-4">
                <label for="" class="form-label">{{ trans('user.user_status') }}</label>


                <div class="mt-2">
                    <div class="form-check form-switch">
                        <input id="is_active" name="is_active" checked class="form-check-input" value="1"
                               type="checkbox">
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
    </div>
</div>

@section('scripts')

    <script>

        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };


        var unLoadFile = function(event) {
            let inpFile = $('#inpFile');
            var output = document.getElementById('output');
            output.src = '';
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
                inpFile.attr('value', "");
            }
        };
    </script>

@endsection
