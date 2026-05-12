
@foreach($users as $key => $user)

    <tr>
        <td class="whitespace-nowrap">{{ $firstLoopNumber +
 $loop->iteration }}</td>
        <td class="whitespace-nowrap">
            <h4 class="text-primary"><b>{{$user->name }}</b></h4>
        </td>
        <td class="whitespace-nowrap">{{ $user->email }}</td>
        <td class="whitespace-nowrap">{{ $user->phone }}</td>


        <td>

            <div class="form-check form-switch">
                <input  id="check_{{ $loop->iteration }}" name="receiver[]"
                        class="form-check-input checkbox-mark users-receiver" {{$checkAll ? "checked" : ""}}

                        value="{{ $user->tenant_id }}" type="checkbox">

                <label class="form-check-label" for="check_{{ $loop->iteration }}">   {{trans('general.select')}}</label>
            </div>
        </td>
    </tr>
@endforeach

@if($users->count())
    <input type="hidden" id="page-campaigns-id" value="{{$page}}">
    <input type="hidden" id="page-campaigns-last" value="{{$last_page}}">
@endif
