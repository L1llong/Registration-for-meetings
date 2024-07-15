<template>
    <div class="meeting-main-page">
        <MainPageLayout/>
    <MeetingList :meetings="meetingList"/>
    </div>
</template>

<script setup>
import {ref} from 'vue';
import MeetingList from "./blocks/MeetingList.vue";
import MainPageLayout from "./blocks/MainPageLayout.vue";
const meetingList=ref([
    {id:1,name:'Семинар по PHP',place:'Москва',date:'2022-10-10',startTime:'10:00',guestsCount:2},
    {id:2,name:'Конференция по Java',place:'Москва',date:'2022-10-10',startTime:'10:00',guestsCount:123},
    {id:3,name:'Конференция по PHP',place:'Москва',date:'2022-10-10',startTime:'10:00',guestsCount:250},
    {id:4,name:'Конференция по Python',place:'Москва',date:'2022-10-10',startTime:'10:00',guestsCount:5},
])
</script>

<style scoped lang="scss">
</style>
