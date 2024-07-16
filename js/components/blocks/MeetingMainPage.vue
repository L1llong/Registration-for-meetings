<template>
    <div class="meeting-main-page">
        <MainPageLayout
            :searchQuery="searchQuery"
            @updateSearchQuery="searchQuery = $event"
        />
        <MeetingList
            :meetings="filteredGuests"
        />
    </div>
</template>

<script setup>
import {computed,ref} from 'vue';
import MeetingList from "./MeetingList.vue";
import MainPageLayout from "./MainPageLayout.vue";

/*const props = defineProps({
    meetingList: {
        type: Array,
        required: true,
    }
});*/
const meetingList=ref([
    {id:1,name:'Семинар по PHP под руководством Кошарского И.Е. ',place:'Москва',date:'2022-10-10',startTime:'9:00',guestsCount:2},
    {id:2,name:'Конференция по Java под руководством Абрамского М.М.',place:'Питер',date:'2022-10-10',startTime:'12:00',guestsCount:123},
    {id:3,name:'Конференция по PHP под руковдством шефа',place:'Казань',date:'2022-10-12',startTime:'11:00',guestsCount:250},
    {id:4,name:'Конференция по Python под руководством шефа',place:'IT-park',date:'2022-10-16',startTime:'10:00',guestsCount:5},
]);

const searchQuery = ref('');
const filteredGuests = computed(() => {
    if (searchQuery.value === '') {
        return meetingList.value;
    } else {
        return meetingList.value.filter(item => item.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
    }
});

</script>

<style scoped lang="scss">
</style>
