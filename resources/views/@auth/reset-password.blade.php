@extends('@auth._layout')

@section('title') {{ trans('auth.reset-password') }} @endsection

@section('content')

    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
        {{ trans('auth.reset-password')  }} {{tenant()->name ?? "main"}}
    </h2>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <div class="intro-x mt-8">
            <input id="email" type="email" name="email" class=" intro-x login__input form-control py-3 px-4 block" value="{{ old('email') }}" required autofocus placeholder="{{ trans('auth.Email') }}">
            {{--            @error('email')--}}
            {{--            <div class="text-danger mt-2">--}}
            {{--                {{ $message }}--}}
            {{--            </div>--}}
            {{--            @enderror--}}

            <input id="password" class=" intro-x login__input form-control py-3 px-4 block mt-4" type="password" name="password" required autocomplete="current-password" placeholder="{{ trans('auth.Password') }}">
            <input id="confirm_password" class=" intro-x login__input form-control py-3 px-4 block mt-4" type="password" name="confirm_password" required autocomplete="current-password" placeholder="{{ trans('auth.Confirm_password') }}">

            <input id="code" class=" intro-x login__input form-control py-3 px-4 block mt-4" type="text" name="code" required autocomplete="current-password" placeholder="{{ trans('auth.Code') }}">

            {{--            @error('password')--}}
            {{--            <div class="text-danger mt-2">--}}
            {{--                {{ $message }}--}}
            {{--            </div>--}}
            {{--            @enderror--}}

        </div>

{{--        <div class="intro-x flex text-slate-600 dark:text-slate-500 text-xs sm:text-sm mt-4">--}}
{{--            <div class="flex items-center mr-auto">--}}
{{--                <input id="remember-me" type="checkbox" class="form-check-input border mr-2">--}}
{{--                <label class="cursor-pointer select-none" for="remember-me">{{ trans('auth.Remember_me') }}</label>--}}
{{--            </div>--}}
{{--            @if(Route::has('password.request'))--}}
{{--                <a href="{{ route('password.request') }}">{{ trans('auth.Forgot_your_password') }}</a>--}}
{{--            @endif--}}
{{--        </div>--}}

        <div class="intro-x mt-5 xl:mt-8 text-center xl:text-left">
            <button type="submit" class="btn btn-primary py-3 px-4 w-full xl:w-35 xl:mr-3 align-top">     {{ __('Reset Password') }}</button>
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
