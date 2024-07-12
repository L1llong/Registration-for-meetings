<template>
    <div class="guest__container-layout">
        <h1>Список гостей</h1>
        <div class="input__btn-container">
            <div class="container__search">
                <input v-model="localSearchQuery" class="container__search-input" type="text" placeholder="Найти по ФИО">
                <img src="/js/assets/img/search.png" alt="">
            </div>
            <div class="guest__btn">
                <button @click="emitToggleHidden">Добавить нового гостя</button>
            </div>
        </div>
    </div>
</template>

<script>
import { defineComponent, ref, watch } from "vue";

export default defineComponent({
    props: {
        searchQuery: String,
        isHidden: Boolean
    },
    emits: ['updateSearchQuery', 'toggleHidden'],
    setup(props, { emit }) {
        const localSearchQuery = ref(props.searchQuery);

        watch(localSearchQuery, (newValue) => {
            emit('updateSearchQuery', newValue);
        });

        const emitToggleHidden = () => {
            emit('toggleHidden');
        };

        return {
            localSearchQuery,
            emitToggleHidden
        };
    }
});
</script>

<style lang="scss">
.guest__container-layout {
    h1 {
        text-align: center;
        margin: 20px 0;
    }
}
.container__search {
    width: 60%;
    height: 50px;
    border-radius: 5px;
    position: relative;

    &-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        padding: 10px 5px 0 5px;
        border-color: #CFCED4;
    }

    img {
        position: absolute;
        top: 60%;
        transform: translateY(-60%);
        right: 0;
    }
}
.guest__btn {
    & button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: #EFEBF4;
        color: #3A0078;
    }
}

.input__btn-container {
    width: 80%;
    margin: 0 auto;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-around;
}

</style>
