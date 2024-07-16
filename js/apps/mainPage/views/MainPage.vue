<template>
    <MainLayout :username="username">
        <div class="main-page">
<!--            <DefaultMainPage v-if="(meetingsArray.value || []).length === 0"/>-->
            <MeetingMainPage v-else/>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref} from "vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import MeetingMainPage from "../../../components/blocks/MeetingMainPage.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";

const meetingsArray = ref([]);
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";
.main-page{
    margin-top: 32px;
    margin-bottom: 32px;
    font-size: 16px;
}
</style>
