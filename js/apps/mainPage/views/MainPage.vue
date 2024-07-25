<template>
    <MainLayout :username="username">
        <h1 style="display: none">Запланированные собрания</h1>
        <div class="main-page">
            <SecondLevelHeader :countArray="meetingsCountArray"/>
            <DefaultMainPage v-if="defaultShow"/>
            <MeetingMainPage
                v-else
                :meeting-list="meetingsArray"
                @meeting-deleted="sortMeetingsAfterDeleteAndRebuild"
                @meeting-rebuild="sortMeetingsAfterDeleteAndRebuild"
                @meeting-stoped="sortMeetingsAfterDeleteAndRebuild"
                @all-meetings-deleted="sortMeetingsAfterAllDeleteAndRebuild"
                @all-meetings-rebuild="sortMeetingsAfterAllDeleteAndRebuild"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import {ref, computed} from "vue";
import MeetingMainPage from "../../../components/blocks/MeetingMainPage.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";
import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import MeetingsApi from "../../../shared/api/meetingsApi";

const props = defineProps({
    meetings: {
        type: Array,
        default: () => []
    },
    username: String,
    meetingsCountArray: {
        type: Array,
        default: () => [1, 2, 3, 4]
    }
});

const meetingsArray = ref(props.meetings);

const sortMeetingsAfterDeleteAndRebuild = (id) => {
    meetingsArray.value = meetingsArray.value.filter(meeting => meeting.id !== id);
};
const sortMeetingsAfterAllDeleteAndRebuild = (ids) => {
    meetingsArray.value = meetingsArray.value.filter(meeting => !ids.includes(meeting.id));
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
