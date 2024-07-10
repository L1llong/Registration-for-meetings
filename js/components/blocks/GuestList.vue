<template>
    <div class="guest__page">
        <div class="guest__container">
            <div class="guest__container-layout">
                <h1>Список гостей</h1>
                <div class="input__btn-container">
                    <div class="container__search">
                        <input v-model="this.search" class="container__search-input" type="text" placeholder="Найти по ФИО">
                        <img src="/js/assets/img/search.png" alt="">
                    </div>
                    <div class="guest__btn">
                        <button>Добавить нового гостя</button>
                    </div>
                </div>

            </div>

            <div class="guest__container__table">
                <table class="guest-list">
                    <thead>
                    <tr>
                        <th>№</th>
                        <th>ФИО</th>
                        <th>Должность</th>
                        <th>Заместители</th>
                    </tr>
                    </thead>
                    <tbody >
                    <GuestListItem v-for="guest in filteredGuests" :key="guest.id" :item="guest"/>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</template>

<script>
import GuestListItem from "../item/GuestListItem.vue";
import { defineComponent } from "vue";
import { computed } from 'vue';


export default defineComponent({
    components: { GuestListItem },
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
                id: 2, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 3, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 4, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 5, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            }]

        const filteredGuests = computed(() => {
            return guests.filter(guest => {
                return guest.fullName.toLowerCase().includes(search.toLowerCase());
            });
        });

        return {
            guests,
            search,
            filteredGuests
        };
    }
});
</script>

<style lang="scss">
.guest__page{
    font-size: 16px;
}
.guest__container{
    font-weight: 600;

}
.guest__container-layout {
    margin: 32px 0;
    h1 {
        text-align: center;
    }
}

.container__search {
    width: 60%;
    height: 50px;
    border-radius: 5px;
    margin: 0 auto;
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

.guest__container {
    width: 80%;
    margin: 0 auto;
}

.guest-list {
    width: 100%;
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.guest-list th {
    color: #666;
    text-align: left;
    padding: 8px;
}

.guest-list td {
    border-bottom: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.guest-list tr:last-child td {
    border-bottom: none;
}
.guest__btn{
& button{
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #EFEBF4;
    color:#3A0078
}

}
.input__btn-container{
    margin: 30px 0;
    display: flex;
    align-items: center;
    justify-content: space-around;
}

</style>
