<template>
    <div class="guest-layout">
        <h1 class="guest-layout__title">
            Список гостей
        </h1>
        <div class="guest-layout__input-container input-container">
            <div class="input-container__search">
                <input
                    v-model="localSearchQuery"
                    type="text"
                    placeholder="Найти по ФИО или должности"
                    class="input-container__search-input"
                >
                <img
                    src="/js/assets/img/search.png"
                    alt=""
                >
            </div>
            <div class="input-container__btn">
                <button
                    class="input-container__btn-add"
                    @click="emitToggleHidden"
                >
                    Добавить нового гостя
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, watch} from "vue";

const props = defineProps({
    searchQuery: String,
    isHidden: Boolean
});
const emit = defineEmits(['updateSearchQuery', 'toggleHidden']);

const localSearchQuery = ref(props.searchQuery);

watch(localSearchQuery, (newValue) => {
    emit('updateSearchQuery', newValue);
});

const emitToggleHidden = () => {
    emit('toggleHidden');
};
</script>

<style scoped lang="scss">

@media (max-width: 1031px) {
}

.guest-layout {
    margin: 20px 0;
    display: flex;
    flex-direction: column;
    justify-content: center;

    .guest-layout__title {
        text-align: center;
        margin: 20px 0;
    }
}

.guest-layout__input-container {
    width: 70%;
    margin: 0 auto 30px auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
}

.input-container__search {
    width: 70%;
    height: 50px;
    border-radius: 5px;
    position: relative;

    .input-container__search-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        border: 1px solid #CFCED4;
        padding-left: 10px;
        outline: none;
    }

    img {
        position: absolute;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
    }
}

.input-container__btn {
    .input-container__btn-add {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: #6C11C9;
        color: white;
    }
}
</style>
