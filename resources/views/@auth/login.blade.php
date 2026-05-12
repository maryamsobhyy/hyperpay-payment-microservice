@extends('@auth._layout')

@section('title')
    {{ trans('auth.Login') }}
@endsection

@section('content')
    <a href="" class="-intro-x flex items-center pt-5">

        @if(app()->getLocale() != 'en')
            <a href="{{ route('language', ['language'=>'en']) }}">
                <img alt="" style="width: 50px" src="{{url("logo/america.png")}}">
            </a>
        @else
            <a href="{{ route('language', ['language'=>'ar']) }}">
                <img alt="" style="width: 50px" src="{{url("logo/saudiLogo.png")}}">
            </a>
        @endif


    </a>
    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
        {{ trans('auth.Login')  }} {{tenant()->name ?? ''}}
    </h2>

    <form action="{{ route('login') }}" method="post" enctype="multipart/form-data">
        {{csrf_field()}}

        <div class="intro-x mt-8">

            <input id="email" type="email" name="email" class=" intro-x login__input form-control py-3 px-4 block"
                   value="{{ old('email') }}" required autofocus placeholder="{{ trans('auth.Email') }}">
            {{--            @error('email')--}}
            {{--            <div class="text-danger mt-2">--}}
            {{--                {{ $message }}--}}
            {{--            </div>--}}
            {{--            @enderror--}}


            <div class="input-group mt-4">

                <input type="password" name="password" class="form-control"  placeholder="{{ trans('auth.Password') }}" aria-label="Password" aria-describedby="input-group-email">
                <div  class="input-group-text show-password" style="cursor: pointer">
                    <i data-lucide="eye" class="block mx-auto"></i>
                </div>
             </div>
            {{--            @error('password')--}}
            {{--            <div class="text-danger mt-2">--}}
            {{--                {{ $message }}--}}
            {{--            </div>--}}
            {{--            @enderror--}}

        </div>

        <div class="intro-x flex text-slate-600 dark:text-slate-500 text-xs sm:text-sm mt-4">
            <div class="flex items-center mr-auto">
                <input id="remember-me" type="checkbox" class="form-check-input border mr-2">
                <label class="cursor-pointer select-none" for="remember-me">{{ trans('auth.Remember_me') }}</label>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}">{{ trans('auth.Forgot_your_password') }}</a>
            @endif
        </div>

        <div class="intro-x mt-5 xl:mt-8 text-center xl:text-left">
            <button type="submit"
                    class="btn btn-primary py-3 px-4 w-full xl:w-32 xl:mr-3 align-top">{{ trans('auth.Login') }}</button>
            {{--            <button class="btn btn-outline-secondary py-3 px-4 w-full xl:w-32 mt-3 xl:mt-0 align-top">Register</button>--}}
        </div>

    </form>
    @if(isset($errors) && count($errors) > 0)
        @if ($errors->any())
            <div class="intro-x alert alert-danger mt-5">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif

    {{--    <div class="intro-x mt-5 xl:mt-10 text-slate-600 dark:text-slate-500 text-center xl:text-left">--}}
    {{--        <span>By signin up, you agree to our</span>--}}
    {{--        <a class="text-primary dark:text-slate-200" href="">Terms and Conditions</a>--}}
    {{--        <span>&</span>--}}
    {{--        <a class="text-primary dark:text-slate-200" href="">Privacy Policy</a>--}}
    {{--    </div>--}}

@endsection
