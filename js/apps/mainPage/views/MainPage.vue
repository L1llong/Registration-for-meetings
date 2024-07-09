<template>
    <MainLayout>
<!--       <div class="block">-->
<!--            <DefaultHeader :username="props.username"/>-->
<!--            Hello from <span>future</span> main page!-->
<!--        </div>-->

<slot>
    <SecondLevelHeader></SecondLevelHeader>
</slot>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});

import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.block {
    color: black;
    width: 100vw;
    height: 100vh;
    span {
        color: blue;
    }
}
</style>
