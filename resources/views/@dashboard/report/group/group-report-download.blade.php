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
                <th class="whitespace-nowrap">{{ trans('Group.Name') }}</th>
                <th class="whitespace-nowrap">{{ trans('Groups.BranchName') }}</th>
                <th class="whitespace-nowrap">{{ trans('Groups.employees') }}</th>
                <th class="whitespace-nowrap">{{ trans('Groups.moderators') }}</th>

                <th class="whitespace-nowrap">{{ trans('Groups.is_active') }}</th>

                <th class="whitespace-nowrap">{{ trans('Groups.created_at') }}</th>


            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $group)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ $group->name }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">{{ $group->branch->name}}</td>
                        <td class="whitespace-nowrap">{{ optional($group->employees)->count()}}</td>
                        <td class="whitespace-nowrap">{{ optional($group->moderator)->count()}}</td>



                        <td class="whitespace-nowrap">
                            @if($group->is_active == 1)
                                <span class="btn btn-success btn-sm">{{ trans('Groups.yes') }}</span>
                            @else
                                <span class="btn btn-danger btn-sm">{{ trans('Groups.no') }}</span>
                            @endif
                        </td>


                        <td class="whitespace-nowrap">{{ $group->created_at->format('Y-m-d')}}</td>

                    </tr>

                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>

