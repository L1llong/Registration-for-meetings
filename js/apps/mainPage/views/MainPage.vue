<template>
    <MainLayout :username="username">
        <div class="main-page">
            <DefaultMainPage v-show="(meetingsArray.value || []).length === 0"></DefaultMainPage>
        </div>
    </MainLayout>
</template>

<script>
import {defineComponent,defineProps, ref} from "vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import DefaultMainPage from "../../../components/blocks/DefaultMainPage.vue";
export default defineComponent({
    components: { MainLayout, DefaultMainPage },
    props: {
        username: String
    },
    setup() {
        const meetingsArray=ref([]);
        return{
            meetingsArray
        }
    }

});


import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";
.main-page{
    margin-top: 32px;
    font-size: 16px;
}
</style>
