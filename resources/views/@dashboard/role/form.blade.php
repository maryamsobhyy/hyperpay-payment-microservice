{{--{{dd($role['data']['role']->hasPermissionTo($data['loginPermission']->name))}}--}}
<div class="intro-y box mt-5">
    <div
        class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
        <button  type="button" class="btn btn-primary shadow-md mr-2">{{ trans('role.permission_dashboard') }}</button>
    </div>

    <div id="inline-form" class="p-5">
        <div class="preview">
            <div class="row ">
                <div class="col-12 col-lg-6">

                    <div class="">
                        <label class="form-check-label ml-0" for="example5">Role Name</label>

                        <input type="text" name="name" id="example5" class="form-control col-span-6" placeholder="Input inline 1"
                               value="{{old('name',isset($role['data']['role']) ? $role['data']['role']->name : "")}}">


                    </div>
                </div>
                <div class="col-12 col-lg-2 pt-25">
                    <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                        <label class="form-check-label ml-0"  for=check_all">{{ trans('role.select_all') }}</label>
                        <input id="check_all" @if(isset($role['data']['role']) && $permissions->count() == $role['data']['role']->permissions()->count()) checked @endif onclick="checkAll()" class="show-code form-check-input mr-0 ml-3"
                               type="checkbox">
                    </div>
                </div>
                <div class="col-12 col-lg-2 pt-25">
                    <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                        <label class="form-check-label ml-0" for="show-example-5"> {{ trans('role.login') }}</label>
                        <input id="show-example-5 switch-s-1_login mr-2" name="permissions[]"
                               data-target="#vertical-form"
                               class="for_check_all  form-check-input mr-0 ml-3"
                               value=" {{$data['loginPermission']->id }}"
                               {{isset($role['data']['role']) && $role['data']['role']->hasPermissionTo($data['loginPermission']->name) ? 'checked':''}} type="checkbox">
                    </div>
                </div>
            </div>








            <!-- <div class="grid grid-cols-12 gap-2">

                <label class="form-check-label ml-0" for="example5">Role Name</label>

                <input type="text" name="name" id="example5" class="form-control col-span-6" placeholder="Input inline 1"
                     value="{{old('name',isset($role['data']['role']) ? $role['data']['role']->name : "")}}">










                <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                    <label class="form-check-label ml-0"  for=check_all">{{ trans('role.select_all') }}</label>
                    <input id="check_all" @if(isset($role['data']['role']) && $permissions->count() == $role['data']['role']->permissions()->count()) checked @endif onclick="checkAll()" class="show-code form-check-input mr-0 ml-3"
                           type="checkbox">
                </div>

                <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                    <label class="form-check-label ml-0" for="show-example-5"> {{ trans('role.login') }}</label>
                    <input id="show-example-5 switch-s-1_login mr-2" name="permissions[]"
                           data-target="#vertical-form"
                           class="for_check_all  form-check-input mr-0 ml-3"
                           value=" {{$data['loginPermission']->id }}"
                           {{isset($role['data']['role']) && $role['data']['role']->hasPermissionTo($data['loginPermission']->name) ? 'checked':''}} type="checkbox">
                </div>
            </div> -->

        </div>

    </div>
</div>
<div class="grid grid-cols-12 gap-6 mt-5">


    @php
        $count = 0;
    @endphp

    @foreach($data['modules'] as $module)
        @if(in_array($module->name , []))
            @continue
        @endif
        @if(!auth()->user()->hasPermissionTo($module->permissions()->first()->name))
            @continue
        @endif
        @if($count == 7)
            @php
                $count = 0;
            @endphp
        @endif
        {{--        {{dd($module->permissions)}}--}}
        <!-- BEGIN: Users Layout -->
        <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-3">
            <div class="box">
                <div class="p-5 item-center">
                    <button type="button"
                            class="btn btn-sm btn-{{isset($data['classes'][$count]) ? $data['classes'][$count] : 'primary'}} w-24 mr-1 mb-2">
                        {{$module->name}}</button>


                    <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                        <label class="form-check-label ml-0" for="show-example-{{ $module->id }}"> {{ trans('role.select_all') }}</label>
                        <input id="switch-all-{{ $module->id }}" data-target="#vertical-form"
                               onclick="checkAllModule('{{$module->id}}')"
                               class="for_check_all form-check-input mr-0 ml-3" type="checkbox">
                    </div>
                </div>

                @foreach($module->permissions as $permission)
                    @can($permission->name)

                        <div
                            class="flex justify-center lg:justify-end items-center p-3 border-t border-slate-200/60 dark:border-darkmode-400">
                            <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                                <label class="form-check-label ml-0"
                                       for="show-example-{{ $permission->id }}"> {{__($permission->name)}}</label>
                                <input id="module_permissions_{{ $module->id }}"  name="permissions[]"    value="{{$permission->id}}"
                                       class="module_permissions_{{$module->id}} for_check_all  form-check-input mr-0 ml-3"
                                       {{isset($role['data']['role']) && $role['data']['role']->hasPermissionTo($permission->name) ? 'checked':''}} type="checkbox">
                            </div>
                        </div>
                    @endcan
                @endforeach
            </div>
        </div>

        @php
            $count++;
        @endphp
    @endforeach


    <!-- END: Users Layout -->

</div>
<div class="intro-y box mt-5">
    <div
        class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
        <button type="submit" class="btn btn-primary shadow-md mr-2">Save</button>

        <a href="{{ route('role.index') }}">
            <button type="button" class="btn btn-danger">Exit</button>
        </a>
    </div>
</div>
