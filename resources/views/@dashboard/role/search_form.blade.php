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
                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">

                        <input type="text" name="search" class="form-control " placeholder="Search" >
                    </div>
                    <!-- <div class=" col-span-12 sm:col-span-6 xl:col-span-3">
                        {{--                    <input type="text" name="number_of_users" class="form-control " placeholder="Number Of Users">--}}

                    </div>
                    <div class=" col-span-12 sm:col-span-6 xl:col-span-3">

                        {{--                    <input type="text" name="price" class="form-control col-span-3" placeholder="Price" >--}}
                    </div> -->

                    <div class="col-span-12 sm:col-span-6 xl:col-span-3">
                        <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                        <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
