<div>
    <div class="detail-button-wrapper">
        <button class="detail-button" wire:click="openModal">
        詳細
        </button>
    </div>
    @if ($showModal && $contact)
    <div class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <button wire:click="closeModal()">×</button>
            </div>
            <div class="modal-body">
                <dl>
                    <dt>名前</dt>
                    <dd>{{ $contact->first_name }} {{ $contact->last_name }}</dd>
                    <dt>性別</dt>
                    <dd>
                        @if($contact->gender == 1) 男性
                        @elseif($contact->gender == 2) 女性
                        @elseif($contact->gender == 3) その他
                        @endif
                    </dd>
                    <dt>メールアドレス</dt>
                    <dd>{{ $contact->email }}</dd>
                    <dt>電話番号</dt>
                    <dd>{{ $contact->tel }}</dd>
                    <dt>住所</dt>
                    <dd>{{ $contact->address }}</dd>
                    <dt>建物名</dt>
                    <dd>{{ $contact->building }}</dd>
                    <dt>お問い合わせ内容</dt>
                    <dd>{{ $contact->detail }}</dd>
                </dl>
            </div>
            <div class="modal-footer">
                 <button class="delete-button" wire:click="deleteContact">削除</button>
            </div>
        </div>
    </div>
    @endif
</div>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .modal {
        font-family: 'Noto Sans JP', sans-serif;
        background-color: #fff;
        border: 1px solid #8c7662;
        border-radius: 5px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        width: 80%;
        max-width: 600px;
        padding: 30px;
        color: #4e342e;
    }

    .modal-header {
        position: relative;
        color: #4e342e;
        font-weight: bold;
        padding: 0;
        border-radius: 10px 10px 0 0;
        margin-bottom: 10px;
    }

    .modal-header button {
        background: none;
        border: 2px solid #4e342e;
        color: #4e342e;
        font-size: 1.5em;
        cursor: pointer;
        position: absolute;
        top: -10px;
        right: -10px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-body {
        font-size: 0.9em;
        margin-bottom: 20px;
        text-align: left;
        padding-top: 30px;
    }

    .modal-body dl {
        display: grid;
        grid-template-columns: 150px auto;
        gap: 15px 20px;
        text-aligen: center;
    }

    .modal-body dt {
        font-weight: bold;
        text-align: right;
    }

    .modal-body dd {
        margin: 0;
    }

    .modal-footer {
        text-align: center;
        margin-top: 30px;
        padding: 50px 0;
    }

    .delete-button {
        background-color: #dc143c;
        color: #fff;
        border: none;
        border-radius: 5px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        padding: 10px 20px;
        cursor: pointer;
    }
</style>
