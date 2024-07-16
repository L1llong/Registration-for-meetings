<template>
    <DefaultHeader/>
    <div class="markParticipants">
        <div class="markParticipants__header">
            <h1>Совещание у Раиса Республики Алтынстан</h1>
            <span>01.07.24</span>
            <span>08:00</span>
            <button>Начать отметку</button>
        </div>
        <input data-v-630cfbf1="" class="input-search" type="search" placeholder="Найти по имени">
        <div class="markParticipants__content">
            <div class="markParticipants__content-header">
                <span @click="handleClick('all')" :class="{ 'active': activeTab === 'all' }">Все</span>
                <span @click="handleClick('marked')" :class="{ 'active': activeTab === 'marked' }">Отмечены</span>
            </div>
        </div>
    </div>
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
import { ref } from 'vue';
let activeTab = ref('all');

const handleClick = (tab) => {
    activeTab.value = tab
}
</script>

<style lang="scss">
@import "../../../assets/styles/scss/reset.scss";
@media (max-width: 1031px) {
    .default-header {
        width: 100%;
        font-size: 50px !important;
        nav.header-menu {
            display: unset;
            margin-left: unset;
        }
        ul li:nth-child(n+2) {
            display: none;
        }

        img.user-menu__img {
            width: 50px;
        }
    }
    .markParticipants {
        width: 100%;
        font-size: 25px;
    }

    .markParticipants__header{
        span {
            display: none;
        }
        button {
            font-size: 35px;
            margin-left: unset;
            width: 400px;
        }
    }

    .input-search {
        font-size: 35px;
        height: 90px !important;
    }

    span {
        font-size: 50px !important;
    }
}

.markParticipants{
    padding: 0 20px;
    margin-top: 50px;
}

.markParticipants__header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}


.markParticipants__content {
    overflow-y: auto;
    border-radius: 10px;
    border: #CFCED4 1px solid;
    height: 80vh;
}
.markParticipants__content-header{
    text-align: center;
    margin-top: 20px;
    span {
        cursor: pointer;
    }
}

button {
    color: white;
    background-color: #6C11C9;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 20px;
    margin-left: auto;
}

.input-search {
    width: 97%;
    height: 40px;
    border-radius: 5px;
    padding: 4px 16px;
    font-weight: normal;
    border: #888888 1px solid;
    margin-bottom: 30px;
}

span {
    font-size: 18px;
    margin-top: 10px;
    padding: 10px 20px;
}
.active {
    background: #FCF6FF;
    color: #6C11C9;
    text-decoration: underline;
    text-underline-offset: 10px;
}
</style>
