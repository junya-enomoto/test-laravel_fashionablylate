@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
<div class="thanks-background">
    <div class="thanks-container">
    <h2>お問い合わせありがとうございました</h2>
    <a href="{{ url('/confirm') }}" class="home-button">HOME</a>
</div>
@endsection
