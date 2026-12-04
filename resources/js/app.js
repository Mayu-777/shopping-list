import './bootstrap';
import { createApp, ref, computed, watch } from 'vue';
import ShoppingMessage from './components/ShoppingMessage.vue';
import { Pencil, Trash2 } from 'lucide-vue-next';

createApp({
    components: {
        ShoppingMessage: ShoppingMessage,
        Pencil,
        Trash2
    },
    setup() {
        // 描画する商品
        const registeredItems = ref([]);

        // タブ名
        const tabs = ['今日', '明日', '明後日'];

        // 選択中のタブ
        const activeTab = ref('今日');
        const onTabSelect = (select) => {
            activeTab.value = select;
        }

        // 商品追加
        const addItem = async(event) => {
            const formData = new FormData(event.target);
            const itemName = formData.get('item_name');
            const scheduledDate = formData.get('scheduled_date');
            try {
                const response = await fetch(`/api/shopping`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        item_name: itemName,
                        scheduled_date: scheduledDate,
                    })
                });
                if (response.ok) {
                    // JSON形式のデータを取り出す
                    const datas = await response.json();
                    if (datas.scheduled_date === getDate.value) {
                        registeredItems.value.push(datas);
                        event.target.reset();
                    }
                } else {
                    alert('正常なレスポンスではありません');
                }
            } catch {
                alert('通信上の問題が発生しています');
            }
        }

        // 保存する商品に付与する日付を取得
        const getDate = computed(() => {
            const today = new Date();
            if (activeTab.value === '明日') {
                today.setDate(today.getDate() + 1);
            } else if (activeTab.value === '明後日') {
                today.setDate(today.getDate() + 2);
            }

            let year = today.getFullYear();
            let month = String(today.getMonth() + 1).padStart(2, 0);
            let day = String(today.getDate()).padStart(2, 0);
            const date = `${year}-${month}-${day}`;
            return date;
        })

        // /api/shoppingにアクセス
        watch(getDate, async(newValue) => {
            try {
                const response = await fetch(`/api/shopping?scheduled_date=${newValue}`);
                // 正常なレスポンスか確認
                if (response.ok) {
                    // JSON形式のデータを取り出す
                    const datas = await response.json();
                    console.log('GET data:', datas);
                    registeredItems.value = datas.map((item) => {
                        return {...item};
                    });
                } else {
                    alert('正常なレスポンスではありません');
                }
            } catch {
                alert('通信上の問題が発生しています');
            }
        }, { immediate: true })

        // タブ切り替え後にチェック状態を保持する
        const updateCompleted = async(item) => {
            const response = await fetch(`/api/shopping/${item.id}/completed`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    is_completed: item.is_completed
                })
            });
            console.log('PATCH status:', response.status);
            console.log('PATCH response:', await response.json());
        };

        // 完了数
        const completedCount = computed(() => {
            const completedItems = registeredItems.value.filter((completed) => {
                return completed.is_completed === true;
            })
            return completedItems.length;
        })

        return {
            registeredItems,
            tabs,
            activeTab,
            onTabSelect,
            addItem,
            getDate,
            updateCompleted,
            completedCount,
        };
    }
}).mount('#app');
