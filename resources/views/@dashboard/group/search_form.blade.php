<!-- BEGIN: Inline Form -->
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
        <h2 class="font-medium text-base mr-auto">
            {{trans('general.Search')}}
        </h2>
        <div class="form-check form-switch w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">

        </div>
    </div>
    <div id="inline-form" class="p-5">
        <div class="preview">
            <form method="get" action="{{url()->current()}}">
                <div class="grid grid-cols-12 gap-2">
                    <input type="text" name="search" class="form-control col-span-3" placeholder="Name Or Details" >




{{--                    <div class="col-span-3">--}}

{{--                        <select name="moderators" id="moderators" data-placeholder="Select Type" class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1" hidden="hidden">--}}
{{--                            <option value="" selected="true">Choose</option>--}}
{{--                            @foreach($moderators as $moderators)--}}
{{--                                <option value="{{ $moderators->id }}">{{ getTrans($moderators->name, lang()) }}</option>--}}

{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}

{{--                    <div class="col-span-3">--}}

{{--                        <select name="employee" id="employee" data-placeholder="Select Type" class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1" hidden="hidden">--}}
{{--                            <option value="" selected="true">Choose</option>--}}
{{--                            @foreach($employees as $employee)--}}
{{--                                <option value="{{ $employee->id }}">{{ $employee->name}}</option>--}}

{{--                            @endforeach--}}
{{--                        </select>--}}
{{--                    </div>--}}
                    <div class="col-span-3">

                        <select name="branch" id="branch" data-placeholder="Select Type" class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1" hidden="hidden">
                            <option value="true" selected="true">Branch Name2</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name}}</option>

                            @endforeach
                        </select>
                    </div>



                    <div class="col-span-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
