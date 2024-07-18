<template>
    <div class="meeting-main-page">
        <MainPageLayout
            :searchQuery="searchQuery"
            @updateSearchQuery="searchQuery = $event"
        />
        <MeetingList
            :meetings="filteredGuests"
            @meetingDeleted="$emit('meetingDeleted', $event)"
        />
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import MeetingList from "./MeetingList.vue";
import MainPageLayout from "./MainPageLayout.vue";

const props = defineProps({
    meetingList: {
        type: Array,
        required: true,
    }
});
const emit = defineEmits(['meetingDeleted']);

const searchQuery = ref('');

const filteredGuests = computed(() => {
    if (searchQuery.value === '') {
        return props.meetingList;
    } else {
        return props.meetingList.filter(item => item.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
    }
});
</script>

<style scoped lang="scss">
</style>
