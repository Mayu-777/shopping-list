@vite('resources/scss/shopping.scss')

<div class="edit-body">
    <div class="edit-title-container">
        <div class="edit-title-icon">✏️</div><h2>商品を編集</h2>
    </div>
    <div class="item-name-container">
        現在の商品名
        <div class="item-name">{{$editItem->item_name}}</div>
    </div>
    <div class="edit-form">
        <div class="edited-item">変更後の商品名</div>
        <form action="/shopping/{{ $editItem->id }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" value="{{$editItem->item_name}}" name="item_name" class="input-item">
            <div class="edit-button-container">
                <button class="update-btn">更新</button>
                <a href="/shopping" class="cancel-btn">キャンセル</a>
            </div>
        </form>
    </div>
</div>
