<template>
    <MainLayout :username="username">
        <div class="main-page">
            <SecondLevelHeader/>
            <DefaultMainPage
                v-if="meetingsArray.length === 0"
            />
            <MeetingMainPage
                v-else
                :meetingList="meetingsArray"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import { ref } from "vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import MeetingMainPage from "../../../components/blocks/MeetingMainPage.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";
import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";

const meetingsArray = ref([ //ЭТОТ МАССИВ ДОЛЖЕН ПОЛУЧАТЬСЯ С СЕРВЕРА
    {id:1,name:'Семинар по PHP под руководством Кошарского И.Е. ',place:'Москва',date:'2022-10-10',startTime:'9:00',guestsCount:2},
    {id:2,name:'Конференция по Java под руководством Абрамского М.М.',place:'Питер',date:'2022-10-10',startTime:'12:00',guestsCount:123},
    {id:3,name:'Конференция по PHP под руковдством шефа',place:'Казань',date:'2022-10-12',startTime:'11:00',guestsCount:250},
    {id:4,name:'Конференция по Python под руководством шефа',place:'IT-park',date:'2022-10-16',startTime:'10:00',guestsCount:5},
]);
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";
.main-page {
    margin-bottom: 32px;
    font-size: 16px;
}
</style>
