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
            <tr bgcolor="#d3d3d3">
                <th class="whitespace-nowrap">#</th>
                <th class="whitespace-nowrap">{{ trans('mission.sub_type') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.moderator_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.performable_name') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.title') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.details') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.status') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.review_status') }}</th>
                <th class="whitespace-nowrap">{{ trans('mission.created_at') }}</th>

            </tr>
            </thead>
            <tbody>

            @if(count($data['data']) > 0)
                @foreach($data['data'] as $key => $mission)
                    <tr>
                        <td class="whitespace-nowrap">{{ $mission->id ?? ""  }}</td>
                        <td class="whitespace-nowrap">{{ getTrans($mission->sub_type->display_name,lang())}}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{ $mission->moderator->name }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary">
                                <b>{{ $mission->performable_id ? $mission->performable->name : trans('notes.notAssigned') }}</b>
                            </h4>
                        </td>
                        <td class="whitespace-nowrap">{{ $mission->title}}</td>
                        <td class="whitespace-nowrap">{{ $mission->details}}</td>
                        <td class="whitespace-nowrap">{{ $mission->status_id ? getTrans($mission->status->status,lang()) : ''}}</td>
                        <td class="whitespace-nowrap">{{ $mission->review_status_id ? getTrans($mission->reviewStatus->status,lang()) : ''}}</td>
                        <td class="whitespace-nowrap">{{ $mission->created_at->format('Y-m-d')}}</td>

                    </tr>
                @endforeach

            @endif
            </tbody>

        </table>

    </div>

</div>
<div class="intro-y box col-span-12">
    <div class="intro-y" style="text-align: right ; font-size: 17px">
        <span>{{trans('reports.Missions Percentage')}}</span>
        : {{$data['note_percentage']}} %
    </div>
    <hr>
    <div class="intro-y" style="text-align: right ; font-size: 17px">
        <span>{{trans('reports.Moderators Created Missions Percentage')}}</span>
        : {{$data['moderator_percentage']}} %
    </div>
    <br>

</div>
