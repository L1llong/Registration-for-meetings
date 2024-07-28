<template>
    <MainLayout
        :username="username"
        :isAdmin="isAdmin"
    >
        <div class="main-page">
            <SecondLevelHeader
                :countArray="countsArray"
            />
            <DefaultMainPage
                v-if="defaultShow"
                @meetings-changed="updateMeetingsArray"
                :start-date="formattedStartDate"
                :end-date="formattedEndDate"
            />
            <MeetingMainPage
                v-else
                :meeting-list="meetingsArray"
                :start-date="formattedStartDate"
                :end-date="formattedEndDate"
                @meeting-deleted="sortMeetingsAfterDeleteAndRebuild"
                @meeting-rebuild="sortMeetingsAfterDeleteAndRebuild"
                @meeting-stoped="sortMeetingsAfterDeleteAndRebuild"
                @all-meetings-deleted="sortMeetingsAfterAllDeleteAndRebuild"
                @all-meetings-rebuild="sortMeetingsAfterAllDeleteAndRebuild"
                @meetings-changed="updateMeetingsArray"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, computed, toRaw } from "vue";
import MeetingMainPage from "../../../components/blocks/MeetingMainPage.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";
import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";

const props = defineProps({
    meetings: {
        type: Array,
        default: () => []
    },
    meetingsCountArray: {
        type: Array,
        default: () => [1, 2, 3, 4]
    },
    username: String,
    isAdmin: Boolean,
    startDefault: String,
    finalDefault: String,
});

const meetingsArray = ref(props.meetings);
const countsArray = ref(props.meetingsCountArray);
const startDate = ref(props.startDefault);
const endDate = ref(props.finalDefault);

const formattedStartDate = computed(() => formatDateForInput(startDate.value));
const formattedEndDate = computed(() => formatDateForInput(endDate.value));

const formatDateForInput = (dateString) => {
    if (!dateString) return '';
    const [day, month, year] = dateString.split('-');
    return `${year}-${month}-${day}`;
};

const sortMeetingsAfterDeleteAndRebuild = (id) => {
    meetingsArray.value = meetingsArray.value.filter(meeting => meeting.id !== id);
};
const sortMeetingsAfterAllDeleteAndRebuild = (ids) => {
    meetingsArray.value = meetingsArray.value.filter(meeting => !ids.includes(meeting.id));
};

const updateMeetingsArray = (responceData) => {
    console.log('Response Data:', responceData.period); // Отладка

    if (!responceData || typeof responceData !== 'object') {
        console.error('Invalid response data:', responceData);
        return;
    }

    if (!Array.isArray(responceData.meetings)) {
        console.error('Expected meetings to be an array, but got:', responceData.meetings);
        return;
    }

    if (!Array.isArray(responceData.counts)) {
        console.error('Expected counts to be an array, but got:', responceData.counts);
        return;
    }

    meetingsArray.value = responceData.meetings;
    countsArray.value = responceData.counts;
    startDate.value = responceData.period.start;
    endDate.value = responceData.period.finish;
    console.log('Updated countsArray:', toRaw(countsArray.value)); // Отладка
};

const defaultShow = computed(() =>
    meetingsArray.value.length === 0 &&
    new URLSearchParams(window.location.search).toString() === ''
);
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

@media (max-width: 1031px) {
    h1 {
        display: block !important;
        font-size: 60px !important;
        text-align: center;
    }

    .main-page {
        font-size: xxx-large !important;
    }
}

.main-page {
    margin-bottom: 32px;
    font-size: 16px;
}
</style>
