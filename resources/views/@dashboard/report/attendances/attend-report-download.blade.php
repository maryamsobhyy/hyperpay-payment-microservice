<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<meta charset="UTF-8">
<style>
    * {
        font-family: 'Amiri', serif;
    }
</style>

<div class="intro-y box col-span-12">
    <div class="overflow-auto">
        <table class="table table-report  table1">
            <thead>
            <tr>
                <th class="whitespace-nowrap">#</th>

                <th class="whitespace-nowrap">{{ trans('report.date') }}</th>
                <th class="whitespace-nowrap">{{ trans('report.attend_time') }}</th>
                <th class="whitespace-nowrap">{{ trans('report.leave_time') }}</th>
            </tr>
            </thead>
            <tbody>

            @if(count($data) > 0)
                @foreach($data as $key => $value)
                    <tr>
                        <td class="whitespace-nowrap">{{ ++$key }}</td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{$value['date'] }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{$value['attend_time'] }}</b></h4>
                        </td>
                        <td class="whitespace-nowrap">
                            <h4 class="text-primary"><b>{{$value['leave_time'] }}</b></h4>
                        </td>

                    </tr>
                @endforeach

            @else
                <tr>
                    <td colspan="9"
                        class="whitespace-nowrap text-center">{{ trans('general.No_data_to_show') }}</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>

