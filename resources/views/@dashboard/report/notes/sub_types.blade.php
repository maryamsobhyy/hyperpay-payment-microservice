@foreach($types as $type)

    <option
        {{request()->input('sub_type_id') == $type->id ? 'selected' : ''}}  value="{{ $type->id }}">{{ getTrans($type->display_name, lang()) }}</option>
@endforeach
