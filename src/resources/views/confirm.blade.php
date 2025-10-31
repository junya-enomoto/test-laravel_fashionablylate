@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
@endsection

@section('content')
    <div class="container">
        <div class="section-title">Contact</div>
        <form action="{{ route('confirm_post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="first_name">お名前<span class="required">※</span></label>
                <div class="name-inputs">
                    <div class="input-area">
                        <input type="text" id="first_name" name="first_name" placeholder="例：山田" value="{{ old('first_name') }}">
                        @error('first_name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="input-area">
                        <input type="text" id="last_name" name="last_name" placeholder="例：太郎" value="{{ old('last_name') }}">
                        @error('last_name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>性別 <span class="required">※</span></label>
                <div class="input-area">
                    <div class="gender-options">
                        <label><input type="radio" name="gender" value="1" {{ old('gender', '1') == '1' ? 'checked' : '' }}> 男性</label>
                        <label><input type="radio" name="gender" value="2" {{ old('gender') == '2' ? 'checked' : '' }}> 女性</label>
                        <label><input type="radio" name="gender" value="3" {{ old('gender') == '3' ? 'checked' : '' }}> その他</label>
                    </div>
                    @error('gender')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="email">メールアドレス <span class="required">※</span></label>
                <div class="input-area">
                    <input type="email" id="email" name="email" placeholder="例：test@example.com" value="{{ old('email') }}">
                </div>
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="tel_part1">電話番号 <span class="required">※</span></label>
                <div class="input-area">
                    <div class="phone-inputs">
                        <input type="tel" name="tel_part1" placeholder="080" value="{{ old('tel_part1') }}">
                        <div> - </div>
                        <input type="tel" name="tel_part2" placeholder="1234" value="{{ old('tel_part2') }}">
                        <div> - </div>
                        <input type="tel" name="tel_part3" placeholder="5678" value="{{ old('tel_part3') }}">
                    </div>
                    @error('tel')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="address">住所 <span class="required">※</span></label>
                <div class="input-area">
                    <input type="text" id="address" name="address" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" value="{{ old('address') }}">
                    @error('address')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="building">建物名</label>
                <div class="input-area">
                    <input type="text" id="building" name="building" placeholder="例：千駄ヶ谷マンション101" value="{{ old('building') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="category_id">お問い合わせの種類 <span class="required">※</span></label>
                <div class="input-area">
                    <select id="category_id" name="category_id">
                        <option value="">選択してください</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->content }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="detail">お問い合わせ内容 <span class="required">※</span></label>
                <div class="input-area">
                    <textarea id="detail" name="detail" rows="5" placeholder="お問い合わせ内容をご記載ください"></textarea>
                </div>
                @error('detail')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit">確認画面</button>
        </form>
    </div>
@endsection

