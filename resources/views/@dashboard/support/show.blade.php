@extends('@dashboard._layouts.master')

@section('title')
    {{ trans('support.title') }}
@endsection

@section('meta')
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
@endsection

@section('head')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb" class="-intro-x mr-auto hidden sm:flex">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('dashboard.index') }}">{{ trans('general.Dashboard') }}</a>
            </li>
            <li class="breadcrumb-item"><a class="preloader_link"
                                           href="{{ route('support.index') }}">{{ trans('general.Supports') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ trans('general.Show') }}</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-12">
            <!-- BEGIN: Input -->
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">
                        {{$data['support']->title }}
                    </h2>
                </div>

                <div class="p-5">
                    <div class="preview mb-4">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.user') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ ($data['support'])? $data['support']->supportable->name : '-'}}"
                                       disabled>
                            </div>

                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.type') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ ($data['support']) ? getTrans($data['support']->type->display_name,lang()) : '-'}}"
                                       disabled>
                            </div>

                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.title') }}</label>
                                <input type="text" class="form-control"
                                       value="{{ ($data['support'])? $data['support']->title : '-'}}" disabled>
                            </div>

                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.priority') }}</label>
                                <select name="priority" id="selectPriority" onchange="changePriority()"
                                        data-placeholder="Select Type 1"
                                        class="items tom-select w-full form-control @error('priority') border-danger @enderror"
                                        required id="priority">
                                    <option value="">Choose</option>
                                    @foreach($priorities as $priority)
                                        <option value="{{ $priority }}"
                                                @if($priority == $data['support']->priority) selected @endif >{{$priority}}</option>
                                    @endforeach
                                </select>

                                @error('priority')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.status') }}</label>

                                <select name="status" id="selectStatus" onchange="changeStatus()"
                                        class="tom-select w-full form-control @error('status') border-danger @enderror"
                                        required id="status">
                                    <option value="">Choose</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}"
                                                @if($status == $data['support']->status) selected @endif >{{$status}}</option>
                                    @endforeach
                                </select>

                                @error('status')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="col-span-4">
                                <label class="form-label">{{ trans('support.body') }}</label>
                                <textarea class="form-control"
                                          disabled>{{ ($data['support'])? $data['support']->body : '-'}}</textarea>

                            </div>

                        </div>
                    </div>
                </div>
            </div>


        </div>
        <div class="intro-y col-span-12 lg:col-span-12 2xl:col-span-12">
            <div class="chat__box box">
                <!-- BEGIN: Chat Active -->
                <div class="h-full flex flex-col" style="">
                    <div
                        class="flex flex-col sm:flex-row border-b border-slate-200/60 dark:border-darkmode-400 px-5 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 flex-none image-fit relative">
                                {{--                                <img alt="Midone - HTML Admin Template" class="rounded-full"--}}
                                {{--                                     src="{{ tenant('id') ? url('images/tenants' . tenant('id') . '/lookups/images/' . $data['support']->supportable->image) : url($data['support']->supportable->logo)}}">--}}
                            </div>

                            {{--                            {{dd($data['support']->supportable)}}--}}
                            <div class="ml-3 mr-auto">
                                <div class="font-medium text-base">{{$data['support']->supportable->name}}</div>

                            </div>
                        </div>

                    </div>

                    <div class="overflow-y-scroll scrollbar-hidden px-5 pt-5 flex-1">
                        @if(tenant('id') == null)
                            @foreach($data['support']->threads()->take(7)->latest()->get() as $thread)
                                {{--    {{dd($data['support']->threads,$data['support']->threads['2']->files)}}--}}
                                <div
                                    class="chat__box__text-box flex items-end float-{{$thread->senderable_type == "App\Models\Organization" ? 'left' : 'right'}}  mb-4">
                                    @if($thread->senderable_type == "App\Models\Organization" )
                                        <div class="w-10 h-10 hidden sm:block flex-none image-fit relative mr-5">
                                            <img alt="Midone - HTML Admin Template" class="rounded-full"
                                                 src="{{$thread->senderable_type == "App\Models\Organization" ? $thread->senderable->logo : auth()->user()->image}}">
                                        </div>
                                    @endif
                                    <div
                                        class="{{$thread->senderable_type == "App\Models\Organization" ? 'bg-slate-100 dark:bg-darkmode-400 px-4 py-3 text-slate-500 rounded-r-md rounded-t-md' : 'bg-primary px-4 py-3 text-white rounded-l-md rounded-t-md'}} ">
                                        {{$thread->message}}
                                        <div
                                            class="mt-1 text-xs text-slate-500">{{$thread->created_at->diffForHumans()}}</div>
                                    </div>
                                    <div class="row">
                                        @foreach($thread->files as $file)
                                            <div class="col-md-3">
                                                <a href="{{$file->file}}" data-lightbox="thread-images">
                                                    <img src="{{$file->file}}" class="img-thumbnail">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if($thread->senderable_type == "App\Models\User" )
                                        <div class="w-10 h-10 hidden sm:block flex-none image-fit relative ml-5">
                                            <img alt="Midone - HTML Admin Template" class="rounded-full"
                                                 src="{{auth()->user()->image}}">
                                        </div>
                                    @endif

                                </div>
                                <div class="clear-both"></div>
                            @endforeach
                        @else
                            @foreach($data['support']->threads()->take(7)->latest()->get() as $thread)

                                <div
                                    class="chat__box__text-box flex items-end float-{{!isset($thread->senderable) || $thread->senderable->type != "admin" ? 'left' : 'right'}}  mb-4">
                                    @if(!isset($thread->senderable) || $thread->senderable->type != "admin" )
                                        <div class="w-10 h-10 hidden sm:block flex-none image-fit relative mr-5">
                                            <img alt="Midone - HTML Admin Template" class="rounded-full"
                                                 src="{{ tenant('id') ? url('logo/02.png') : url( $data['support']->supportable->image)}}">
                                        </div>
                                    @endif
                                    <div
                                        class="{{!isset($thread->senderable) ||$thread->senderable->type != "admin"  ? 'bg-slate-100 dark:bg-darkmode-400 px-4 py-3 text-slate-500 rounded-r-md rounded-t-md' : 'bg-primary px-4 py-3 text-white rounded-l-md rounded-t-md'}} ">

                                        <p> {{$thread->message}} </p><br/>

                                        <div class="row">
                                            @foreach($thread->files as $file)
                                                <div class="col-md-3">
                                                    <a href="{{$file->file}}" data-lightbox="thread-images">
                                                        <img src="{{$file->file}}" class="img-thumbnail">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div
                                            class="mt-1 text-xs text-slate-500">{{$thread->created_at->diffForHumans()}}</div>
                                    </div>


                                    @if(isset($thread->senderable) && $thread->senderable->type == "admin")

                                        <div class="w-10 h-10 hidden sm:block flex-none image-fit relative ml-5">
                                            <img alt="Midone - HTML Admin Template" class="rounded-full"
                                                 src="{{auth()->user()->image}}">
                                        </div>
                                    @endif

                                </div>
                                <div class="clear-both"></div>
                            @endforeach
                        @endif


                    </div>

                    {{--{{dd($data['support']->id)}}--}}
                    @if($data['support']->admin_flag == 1)
                        <form action="{{ route('support-vendor.thread-store') }}" method="post"
                              enctype="multipart/form-data">
                            @else
                                <form action="{{ route('support.thread-store') }}" method="post"
                                      enctype="multipart/form-data">
                                    @endif

                                    @csrf
                                    <div
                                        class="pt-4 pb-10 sm:py-4 flex items-center border-t border-slate-200/60 dark:border-darkmode-400">
                        <textarea name="message"
                                  class="chat__box__input form-control dark:bg-darkmode-600 h-16 resize-none border-transparent px-5 py-3 shadow-none focus:border-transparent focus:ring-0"
                                  rows="1" placeholder="Type your message..."></textarea>
                                        <input type="hidden" name="support_id" value="{{$data['support']->uuid}}">
                                        <div class="flex absolute sm:static left-0 bottom-0 ml-5 sm:ml-0 mb-5 sm:mb-0">

                                            <div class="w-4 h-4 sm:w-5 sm:h-5 relative text-slate-500 mr-3 sm:mr-5">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                     viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor" stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round" icon-name="paperclip"
                                                     data-lucide="paperclip"
                                                     class="lucide lucide-paperclip w-full h-full">
                                                    <path
                                                        d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"></path>
                                                </svg>
                                                <input type="file" name="file[]" multiple
                                                       class="w-full h-full top-0 left-0 absolute opacity-0" id="files">
                                            </div>
                                        </div>
                                        <div id="preview-images" class="flex flex-wrap space-x-2 mb-3"></div>
                                        <button href="javascript:;" type="submit"
                                                class="w-8 h-8 sm:w-10 sm:h-10 block bg-primary text-white rounded-full flex-none flex items-center justify-center mr-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="2"
                                                 stroke-linecap="round"
                                                 stroke-linejoin="round" icon-name="send" data-lucide="send"
                                                 class="lucide lucide-send w-4 h-4">
                                                <line x1="22" y1="2" x2="11" y2="13"></line>
                                                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                            </svg>
                                        </button>


                                    </div>
                                </form>
                </div>


                <!-- END: Chat Active -->
                <!-- BEGIN: Chat Default -->

                <!-- END: Chat Default -->
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        function readURL(input) {
            if (input.files) {
                $('#preview-images').html('');
                Array.from(input.files).forEach(file => {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        let img = $('<img>').attr('src', e.target.result).addClass('img-thumbnail').css('max-width', '100px');
                        $('#preview-images').append(img);
                    }
                    reader.readAsDataURL(file);
                });
            }
        }

        $("#files").on('change', function () {
            readURL(this);
        });

        // change status of the priority
        function changePriority() {
            let priority_value = $('#selectPriority').val();


            let path = '{{ route('support.update', $data['support']->uuid) }}'
            $.ajax({
                type: "patch",
                url: path,
                data: {
                    priority: priority_value,
                    "_token": "{{ csrf_token() }}",
                },

                success: function (response) {
                    swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: response,
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            });
        }

        // change status of the order
        function changeStatus() {
            let status_value = $('#selectStatus').val();

            let path = '{{ route('support.update', $data['support']->uuid) }}'

            $.ajax({
                type: "patch",
                url: path,
                data: {
                    status: status_value,
                    "_token": "{{ csrf_token() }}",
                },

                success: function (response) {
                    swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: response,
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            });
        }
    </script>
@endsection
