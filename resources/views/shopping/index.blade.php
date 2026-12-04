@vite('resources/scss/shopping.scss')
@vite('resources/js/app.js')

<div id="app">
    <div class="title-container">
        <div class="title-icon">🛒</div><h2>買い物リスト</h2>
    </div>
    <shopping-message class="tab-name" :tabs="tabs" @select="onTabSelect" :active-tab="activeTab"></shopping-message>
    <form class="input-container" @submit.prevent="addItem">
        <!-- 日付を送信する欄_画面上非表示 -->
        <input type="hidden" name="scheduled_date" :value="getDate">
        <!-- 商品名を入力する欄_画面上表示 -->
        <input type="text" placeholder="買うものを入力" name="item_name" class="input-item">
        <div class="add-btn">
            <button><div>+</div>追加</button>
        </div>
    </form>
    <div v-for="item in registeredItems" :key="item.id" class="shopping-list">
        <div class="item-info">
            <input type="checkbox" v-model="item.is_completed" :class="{ isCheckedIcon : item.is_completed }" @change="updateCompleted(item)">
            <div class="item-name" :class="{ isChecked : item.is_completed }">@{{ item.item_name }}</div>
        </div>
        <div class="button-container">
            <a :href="`/shopping/edit/${ item.id }`" class="edit-btn">
                <Pencil :size="16"></Pencil>
                編集
            </a>
            <form :action="`/shopping/delete/${ item.id }`" method="POST" class="delete-btn">
                @csrf
                @method('DELETE')
                <button class="delete">
                    <Trash2 :size="16"></Trash2>
                    削除
                </button>
            </form>
        </div>
    </div>
    <div class="completed-items-container">@{{ completedCount }} / @{{ registeredItems.length }}<div class="completed-items">件完了</div></div>
</div>
