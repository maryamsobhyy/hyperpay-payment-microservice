<!-- BEGIN: New Order Modal -->
<div id="new-order-modal_{{$notification_message->uuid}}" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="font-medium text-base mr-auto">
                    New Order
                </h2>
            </div>
            <form method="post" action="{{route('notification_message.update',$notification_message->uuid)}}">
                @csrf
                @method('put')
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                    <div class="col-span-12">
                        <label for="pos-form-3" class="form-label">Title</label>
                        <input id="pos-form-3" type="text" name="key" value="{{$notification_message->key}}" required class="form-control flex-1">
                    </div>
                    @foreach(langs() as $lang)
                    <div class="col-span-12">
                        <label for="pos-form-3" class="form-label">Title ({{ $lang }})</label>
                        <input id="pos-form-3" type="text"name="title_{{ $lang }}"  value="{{getTrans($notification_message->title,$lang)}}" required class="form-control flex-1">
                    </div>
                    @endforeach
                    @foreach(langs() as $lang)
                    <div class="col-span-12">
                        <label for="pos-form-3" class="form-label">Content ({{ $lang }})</label>
                        <textarea id="pos-form-3" type="text" name="content_{{ $lang }}" class="form-control flex-1">{{getTrans($notification_message->content,$lang)}}</textarea>

                    </div>
                    @endforeach
                    <div class="col-span-12">
                        <label for="" class="form-label">{{ trans('notification_message.notification_message_status') }}</label>

                        <div class="mt-2">
                            <div class="form-check form-switch">
                                <input id="is_active" name="is_active" @if($notification_message->is_active == 1) checked @endif class="form-check-input" value="1" type="checkbox">
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        @error('is_active')
                        <div class="text-danger mt-2">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer text-right">
                    <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-32 mr-1">
                        Cancel
                    </button>
                    <button type="submit"  class="btn btn-primary w-32">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
