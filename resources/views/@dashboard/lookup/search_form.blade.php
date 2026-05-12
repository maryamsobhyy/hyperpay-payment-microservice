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
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3">
                        <input type="text" name="name" class="form-control " placeholder="Name" >

                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3">

                        <input type="text" name="parent_name" class="form-control " placeholder="Parent Name">
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3">

                        <select name="parent_id" data-placeholder="Choose Parent" class="tom-select w-full tomselected tomselected1  col-span-3" id="tomselect-2" tabindex="-1" hidden="hidden">
                            <option value="" selected="true">Choose Parent</option>
                            @foreach($parents as $parent)
                                <option value="{{$parent->id}}">{{$parent->name}}</option>

                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                    </div>

{{--                    <input type="text" name="phone" class="form-control col-span-3" placeholder="Phone" >--}}


                </div>
            </form>
        </div>

    </div>
</div>

<!-- END: Inline Form -->
