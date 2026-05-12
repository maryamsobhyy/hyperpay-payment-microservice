<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta charset="UTF-8">
<style>
    * {
        font-family: 'Amiri', serif;
    }
</style>


<div class="intro-y box col-span-12">
    <div class="overflow-auto">

        <table class="table">
            <thead>
            <tr>
                <th class="whitespace-nowrap">#</th>

                <th class="whitespace-nowrap">{{ trans('user.name') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.email') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.phone') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.type') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.is_active') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.created_by') }}</th>
                <th class="whitespace-nowrap">{{ trans('user.updated_by') }}</th>

            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $user)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{$user->name }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ $user->email}}</td>
                        <td class="whitespace-nowrap">{{ $user->phone }}</td>
                        <td class="whitespace-nowrap">{{ $user->type }}</td>

                        <td class="whitespace-nowrap">
                            @if($user->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('user.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('user.no') }}</span>
                            @endif
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($user->createdByUser)? $user->createdByUser->name : 'System' }}</h4>
                            <span class="text-gray-200">{{ custom_date($user->created_at) }}</span>
                        </td>

                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">{{ ($user->updatedByUser)? $user->updatedByUser->name : '' }}</h4>
                            <span class="text-gray-200">{{ ($user->updatedByUser)? custom_date($user->updated_at) : '' }}</span>
                        </td>


                    </tr>
                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

