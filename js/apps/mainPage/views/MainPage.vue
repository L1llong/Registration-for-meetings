<template>
    <MainLayout :username="username">
        <div class="main-page">
            <SecondLevelHeader/>
            <DefaultMainPage
                v-if="defaultShow"
            />
            <MeetingMainPage
                v-else
                :meeting-list="meetingsArray"
                @meeting-deleted="handleMeetingDeleted"
            />
        </div>
    </MainLayout>+
</template>

<script setup>
import {ref, computed} from "vue";
/*import MainLayout from "@layouts/MainLayout.vue";*/
import MainLayout from "../../../shared/layouts/mainLayout/MainLayout.vue";
import MeetingMainPage from "../../../components/blocks/MeetingMainPage.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";
import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";

const props = defineProps({
    meetings: {
        type: Array,
        default: () => []
    },
    username: String,
});

const meetingsArray = ref(props.meetings);

const handleMeetingDeleted = (id) => {
    meetingsArray.value = meetingsArray.value.filter(meeting => meeting.id !== id);
};

const defaultShow = computed(() =>
    meetingsArray.value.length === 0 &&
    new URLSearchParams(window.location.search).toString() === ''
);
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.main-page {
    margin-bottom: 32px;
    font-size: 16px;
}
</style>
