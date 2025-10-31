@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('link')
    <form id="logout-form" method="POST" action="/logout" style="display: none;">
    @csrf
    </form>
    <a class="header__link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    logout
    </a>
@endsection

@section('content')
<main>
    <h2 class="section-title">Admin</h2>
    <div class="container"> 
        <form action="{{ route('admin.search') }}" method="GET" class="search-form">
            <input type="text" class="search-name" name="keyword" placeholder="名前やメールアドレスを入力してください" value="">
            <select class="search-gender" name="gender">
                <option value="00" {{ request('gender') == '00' ? 'selected' : '' }}>性別</option>
                <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
                <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
                <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
            </select>
            <select class="search-category" name="category_id">
                <option value="">種類</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->content }}
                </option>
                @endforeach
            </select>
            <input type="date" class="search-date" name="" value="">
            <button type="submit" class="search-botton">検索</button>
            <button type="button" class="reset-botton" onclick="location.href='{{ route('admin.index') }}'">リセット</button>
        </form>
        {{ $contacts->links('pagination::bootstrap-4') }}
        <table class="results-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>性別</th>
                    <th>メール</th>
                    <th>お問い合わせの種類</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr>
                    <td>{{ $contact->first_name }} {{$contact->last_name}}</td>
                    <td>
                        @if($contact->gender == 1) 男性
                        @elseif($contact->gender == 2) 女性
                        @elseif($contact->gender == 3) その他
                        @endif
                    </td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->category->content }}</td>
                    <td>
                        @livewire('contact-detail', ['contactId' => $contact->id], key($contact->id))
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div> 
</main>

<!-- ページネーションとエクスポートボタン（コメントアウトされてる部分） -->
<!--
<div class="pagination-export">
    {{ $contacts->appends(request()->input())->links() }}
    <form action="{{ route('admin.export') }}" method="GET" style="display:inline;">
        <button type="submit" class="btn-export">CSV出力</button>
    </form>
</div>
-->

@endsection
