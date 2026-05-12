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
            <form method="get" id="filterSearch" action="{{url()->current()}}">
                <div class="grid grid-cols-12 gap-2">

                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.name') }}</label>
                        <select name="user_id"
                                class="tom-select w-full form-control @error('user_id') border-danger @enderror"
                                required
                                id="user_id">
                            @foreach($users  as $user)

                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>

                        @error('user_id')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.from') }}</label>
                        <input type="date" name="date_from" class="form-control col-span-3" placeholder="Date From"
                               value="{{request('date_from')}}">
                    </div>
                    <div class="col-span-4">
                        <label for="type" class="form-label">{{ trans('user.to') }}</label>
                        <input type="date" name="date_to" class="form-control col-span-3" placeholder="Date To"
                               value="{{request('date_to')}}">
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
