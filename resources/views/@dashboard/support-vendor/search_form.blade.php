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
                    <input type="text" name="owner_name" class="form-control col-span-3" placeholder="Owner Name" >


{{--                    <label>Basic</label>--}}
                            <select name="type" data-placeholder="Select Type" class="tom-select w-full tomselected  col-span-3" id="tomselect-1" tabindex="-1" hidden="hidden">
                                <option value="" selected="true">Choose</option>
                                 @foreach(lookups('support') as $support)
                                <option value="{{$support->id}}">{{getTrans($support->display_name,lang())}}</option>

                                @endforeach
                            </select>
{{--                    <label>Basic</label>--}}
                    <select name="priority" data-placeholder="Select Priority" class="tom-select w-full tomselected  col-span-3" id="tomselect-2" tabindex="-1  " hidden="hidden">
                        <option value="" selected="true">Choose Priority</option>
                        @foreach($priorities as $priority)
                            <option value="{{$priority}}">{{$priority}}</option>

                        @endforeach
                    </select>
                    <select name="status" data-placeholder="Select Priority" class="tom-select w-full tomselected  col-span-3" id="tomselect-2" tabindex="-1  " hidden="hidden">
                        <option value="" selected="true">Choose Priority</option>
                        @foreach($statuses as $status)
                            <option value="{{$status}}">{{$status}}</option>

                        @endforeach
                    </select>

{{--                    <div>--}}
{{--                        <label>Basic</label>--}}
{{--                        <div class="mt-2">--}}
{{--                            <select data-placeholder="Select your favorite actors" class="tom-select w-full col-span-3 tomselected" id="tomselect-1" tabindex="-1" hidden="hidden"><option value="1" selected="true">Leonardo DiCaprio</option>--}}

{{--                                <option value="2">Johnny Deep</option>--}}
{{--                                <option value="3">Robert Downey, Jr</option>--}}
{{--                                <option value="4">Samuel L. Jackson</option>--}}
{{--                                <option value="5">Morgan Freeman</option>--}}
{{--                            </select>--}}
{{--                        </div>--}}
{{--                    </div>--}}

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
