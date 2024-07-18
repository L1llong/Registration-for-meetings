<template>
    <div class="guest-layout">
        <h1 class="guest-layout__title">
            Список гостей
        </h1>
        <div class="guest-layout__input-container input-container">
            <div class="input-container__search">
                <input
                    v-model="localSearchQuery"
                    class="input-container__search-input"
                    type="text"
                    placeholder="Найти по ФИО"
                >
                <img
                    class="input-container__search-input__img"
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

<style lang="scss">
.guest-layout {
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
    width: 60%;
    height: 50px;
    border-radius: 5px;
    position: relative;

    .input-container__search-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        padding: 10px 5px 0 5px;
        border-color: #CFCED4;
    }

    .input-container__search-input__img {
        position: absolute;
        top: 60%;
        transform: translateY(-60%);
        right: 0;
    }
}

.input-container__btn {
    .input-container__btn-add {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: #EFEBF4;
        color: #3A0078;
    }
}
</style>
