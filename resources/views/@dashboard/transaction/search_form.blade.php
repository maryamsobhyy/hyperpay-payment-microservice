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
                    <input type="text" name="package_name" class="form-control col-span-3" placeholder="package_name" >

                    <input type="text" name="code" class="form-control col-span-3" placeholder="code" >
                    <input type="text" name="description" class="form-control col-span-3" placeholder="description" >
                    <input type="text" name="checkout_id" class="form-control col-span-3" placeholder="checkout_id" >
                    <input type="text" name="payment_id" class="form-control col-span-3" placeholder="payment_id" >
                    <input type="text" name="client_name" class="form-control col-span-3" placeholder="client_name" >
                    <input type="text" name="client_phone" class="form-control col-span-3" placeholder="client_phone" >
                    <input type="text" name="price" class="form-control col-span-3" placeholder="price Name" >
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
