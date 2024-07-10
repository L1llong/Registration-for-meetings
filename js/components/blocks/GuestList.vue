<template>
    <div class="guest__layout-content">
        <h1>Список гостей</h1>
        <div class="container__search">
            <input v-model="search" class="container__search-input" type="text" placeholder="Найти по ФИО">
        </div>
        <div class="container__title">
            <input type="checkbox">
            <div class="container__title-id">ID</div>
            <div class="container__title-fullname">ФИО</div>
            <div class="container__title-position">Должность</div>
            <div class="container__title-assintance">Помощники</div>
        </div>
    </div>

    <div class="guest__container">
        <div v-for="guest in guests" :key="guest.id" class="guest-list">
            <GuestListItem :item="guest"/>
        </div>
    </div>
</template>

<script>
import GuestListItem from "../item/GuestListItem.vue";
import {defineComponent} from "vue";

export default defineComponent({
    components: {GuestListItem},
    setup() {
        let search = '';
        const guests = [
            {
                id: 1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            }
            // Добавьте других гостей по аналогии
        ];

        return {
            guests,
            search
        };
    }
});
</script>

<style lang="scss">

.guest__container {
    width: 80%;
    margin: 0 auto;
}

.guest-list {
    width: 90%;
}

.guest__layout {
    &-content {
        width: 80%;
        margin: 0 auto;

        & h1 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }
    }
}

.container__search {
    width: 70%;
    height: 40px;
    border-radius: 5px;
    padding: 4px 16px;
    margin: 0 auto;

    &::placeholder {
        font-size: 16px;
        margin-left: 24px;
    }
}

.container__search-input {
    width: 100%;
    height: 40px;
    border-radius: 5px;
    padding: 4px 16px;
    margin: 0 20px;
}

.container__title {
    width: 70%;
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr 1fr;
    font-weight: 600;
    margin: 20px 0;
    text-align: left;

    &-id, &-fullname, &-position, &-assintance {
        text-align: left;
    }
}

</style>
