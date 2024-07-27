<template>
    <div class="meeting-main-page">
        <MainPageLayout
            :search-query="searchQuery"
            :start-date = "startDate"
            :end-date = "endDate"
            @update-search-query="searchQuery = $event"
            @meetings-changed = "$emit('meetingsChanged', $event)"

        />
        <MeetingList
            :meetings="filteredGuests"
            @meeting-deleted="$emit('meetingDeleted', $event)"
            @meeting-rebuild="$emit('meetingRebuild', $event)"
            @meeting-stoped="$emit('meetingStoped', $event)"
            @all-meetings-deleted="$emit('allMeetingsDeleted',$event)"
            @all-meetings-rebuild="$emit('allMeetingsRebuild',$event)"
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
    },
    startDate: {
        type: String,
        required: true
    },
    endDate: {
        type: String,
        required: true
    },
});

const emit = defineEmits(['allMeetingsDeleted', 'allMeetingsRebuild', 'meetingDeleted', 'meetingRebuild','meetingStoped','meetingsChanged']);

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
