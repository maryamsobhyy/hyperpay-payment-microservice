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
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.organization_name') }}</label>
                        <input type="text" name="organization_name" class="form-control col-span-3"
                               placeholder="Organization Name">
                    </div>
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.package_name') }}</label>
                        <input type="text" name="package_name" class="form-control col-span-3"
                               placeholder="Package Name">
                    </div>
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.from') }}</label>
                        <input type="date" name="from" class="form-control col-span-3" placeholder="Date From"
                               value="{{request('from')}}">
                    </div>
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.to') }}</label>
                        <input type="date" name="to" class="form-control col-span-3" placeholder="Date To"
                               value="{{request('to')}}">
                    </div>
                    <div class="col-span-4">
                        <label for="status" class="form-label">{{ trans('user.status') }}</label>
                        <select name="status"
                                class="tom-select w-full form-control @error('status') border-danger @enderror" required
                                id="status">

                            <option value="{{ 1 }}">{{ "Active" }}</option>
                            <option value="{{ 0 }}">{{ "InActive" }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-span-3 mt-3">
                    <button type="submit" class="btn  btn-primary w-24 mr-2 ">{{trans("general.Search")}}</button>
                    <a class="btn  btn-secondary w-24 " href="{{url()->current()}}">{{trans("general.Reset")}}</a>
                </div>


            </form>
        </div>

    </div>
</div>
<!-- END: Inline Form -->
