@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
@endsection

@section('link')
    <a class="header__link" href="/login">
        login
    </a>
@endsection

@section('content')
<main>
    <h2 class="section-title">Register</h2>
    <form method="POST" action="/register">
    @csrf
        <div class="form-group">
            <label>お名前</label>
            <input type="text" name="name" placeholder="例：山田 太郎" value="{{ old('name') }}"/>
            @error('name')
            <div class="error-required">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label>メールアドレス</label>
            <input type="text" name="email" placeholder="例：test@example.com" value="{{ old('email') }}"/>
            @error('email')
                @if($message == 'メールアドレスを入力してください')
                    <div class="error-required">{{ $message }}</div>
                @else($message == 'メールアドレスはメール形式で入力してください')
                    <div class="error-invalid">{{ $message }}</div>
                @endif
            @enderror
        </div>
        <div class="form-group">
            <label>パスワード</label>
            <input type="password" name="password" placeholder="例：coachtechino6" />
            @error('password')
            <div class="error-required">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="register-button">登録</button>
    </form>
</main>
@endsection