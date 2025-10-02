@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/auth/login.css')}}">
@endsection

@section('content')
<div class="login-form-contents">
    <div class="content__heading">
        <h2 class="heading__inner">Login</h2>
    </div>
    <div class="login-form__inner">
        <form class="login-form__form" action="/login" method="POST">
            @csrf
            <div class="login-form__group">
                <label class="login-form__label" for="email">メールアドレス</label>
                <input class="login-form__input" type="mail" name="email" id="email" placeholder="例：test@example.com">
                <p class="login-form__error-message">
                    @error('email')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="login-form__group">
                <label class="login-form__label" for="password">パスワード</label>
                <input class="login-form__input" type="password" name="password" id="password" placeholder="osugi0406">
                <p class="login-form__error-message">
                    @error('password')
                    {{ $message }}
                    @enderror
                </p>
            </div>
            <div class="login-form__group">
                <button class="login-form__button" type="submit">ログイン</button>
            </div>
        </form>
    </div>
</div>
@endsection
