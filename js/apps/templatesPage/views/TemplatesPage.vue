<template>
    <MainLayout :username="props.username">
        <div class="templates-container">
            <h1>Список шаблонов</h1>
            <div class="templates-container__row-container">
                <input v-model="search" class="templates-container__search" type="text" placeholder="Найти по названию">
                <button class="templates-container__create-button">Создать новый шаблон</button>
            </div>
            <div class="templates-container__list">
                <table>
                    <thead>
                    <tr>
                        <th>Название</th>
                        <th>Место</th>
                        <th>Дата</th>
                        <th>Начало</th>
                        <th>Количество гостей</th>
                        <th></th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="template in props.templates" :key="template.id">
                        <td>{{ template.name }}</td>
                        <td>{{ template.place }}</td>
                        <td>{{ template.date }}</td>
                        <td>{{ template.time }}</td>
                        <td>{{ template.guest_count }}</td>
                        <td><img src="/js/assets/img/edit.svg" alt="edit"></td>
                        <td><img src="/js/assets/img/delete.svg" alt="delete"></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
const props = defineProps({
    username: String,
    templates: {
        type: Array,
        default: () => []
    }
});
let search = '';
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/scss/reset";

.templates-container {
    width: 100%;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    & h1 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
    }
    & .templates-container__search {
        width: 70%;
        height: 40px;
        border-radius: 5px;
        padding: 4px 16px;
        font-weight: normal;
        border: #888888 1px solid;
        &::placeholder {
            font-size: 16px;
            margin-left: 24px;
        }
    }
}
.templates-container__create-button {
    background-color: #EFEBF4;
    color: #3A0078;
    border-radius: 10px;
    border: none;
    padding: 10px 20px;
}
.templates-container__row-container {
    display: flex;
    flex-direction: row;
    width: 100%;
    justify-content: space-around;
}
.templates-container__list {
    width: 100%;
    margin-top: 40px;
    table {
        width: 100%;
        thead tr {
            color: #CFCED4;
            display: grid;
            grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
            margin-bottom: 20px;
        }
        tbody tr {
            text-align: center;
            display: grid;
            grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
            padding-bottom: 20px;
            padding-top: 20px;
            border-top: #CFCED4 solid 1px;
            transition: 0.3s;
            cursor: pointer;
            img {
                height: 24px;
                width: 21px;
                cursor: pointer;
            }
        }
        tbody tr:hover {
            background-color: #EFEBF4;
        }
    }
}
</style>
