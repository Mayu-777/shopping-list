<template>
    <div class="tab-container">
        <button v-for="tab in tabs" :key="tab" class="tab" :class="{ 'is-active': activeTab === tab }" @click="handleSelect(tab)"><CalendarDays :size="20" class="calendar" />{{ tab }}</button>
    </div>
</template>

<script setup>
import { CalendarDays } from 'lucide-vue-next';

const props = defineProps({
    tabs: Array,
    activeTab: String
});

const emit = defineEmits(['select']);
const handleSelect = (tab) => {
    emit('select', tab);
};
</script>

<style lang="scss">
@use '../../scss/shopping-tab.scss'
</style>
