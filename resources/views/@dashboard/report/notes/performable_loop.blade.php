@foreach($data as $data_single)
    <option
        {{request()->input('performable_id') == $data_single->id ? "selected" : ""}} value="{{$data_single->id}}">{{$data_single->name}}</option>
@endforeach
