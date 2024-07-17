<template>
    <div class="markModal">
        <div class="markModal__container">
            <div class="markModal__header">
                <hr @click="$emit('close-markModal')">
                <h1>
                    {{ participantIndex }}
                    {{ participantName }}
                </h1>
            </div>
            <div class="markModal__nav">
                <span
                    v-for="(item, index) in nav_items"
                    :key="nav_items[index].id"
                    :class="{ 'active': nav_active === item.value }"
                    @click="nav_active = item.value"
                >
                    {{ item.name }}
                </span>
            </div>
            <div class="markModal__body">
                <div
                    class="markModal__body-holiday"
                    v-if="nav_active === 'holiday'"
                    :key="'holiday'"
                >
                    <label>Конец отпуска:</label>
                    <input type="date">
                </div>
                <div
                    class="markModal__body-trip"
                    v-if="nav_active === 'trip'"
                    :key="'trip'"
                >
                    <h3>Командировка</h3>
                </div>
                <div
                    class="markModal__body-illness"
                    v-if="nav_active === 'illness'"
                    :key="'illness'"
                >
                    <h3>Болезнь</h3>
                </div>
                <div
                    class="markModal__body-other"
                    v-if="nav_active === 'other'"
                    :key="'other'"
                >
                    <h3>Другое</h3>
            </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, defineProps} from 'vue';

const props = defineProps({
    participantIndex: String,
    participantName: String,
});

let nav_active = ref('holiday');
let nav_items = ref([
    {id:1, value: 'holiday', name: 'Отпуск'},
    {id:2, value: 'trip', name: 'Командировка'},
    {id:3, value: 'illness', name: 'Болезнь'},
    {id:4, value: 'other', name: 'Другое'},
])
</script>

<style lang="scss">
@media (max-width: 1031px) {
    h1 {
        font-size: 60px !important;
    }
    span {
        display: block;
        padding: 5px 10px !important
    }

    .markModal__body {
        font-size: xxx-large !important;
    }

    .markModal__body-holiday {
        display: flex;
        justify-content: space-between;
    }
}

.markModal {
    position: fixed;
    bottom: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: flex-end;
}

.markModal__container {
    background-color: #ffffff;
    border: 1px solid #ccc;
    border-radius: 20px;
    width: 100%;
    height: 80%;
}

.markModal__header {
    display: grid;
    justify-content: center;
    border-bottom: 1px solid #888888;
}

.markModal__nav {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    padding: 20px 0;
    border-bottom: 1px solid #888888;
}

.markModal__body {
    margin-top: 40px;
    padding: 0 50px;
    font-size: xx-large;
}

hr {
    width: 10%;
    border-width: thick;
    border-color: #dddddd;
}
</style>
