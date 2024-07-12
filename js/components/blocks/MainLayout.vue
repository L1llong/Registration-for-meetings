<template>
    <DefaultHeader :username="props.username"/>
    <div class="container">
        <SecondLevelHeader></SecondLevelHeader>
        <slot>
            <MainPage></MainPage>
        </slot>
    </div>
</template>

<script setup>
import DefaultHeader from "./DefaultHeader.vue";
import SecondLevelHeader from "./SecondLevelHeader.vue";
import MainPage from "../../apps/mainPage/views/MainPage.vue";

const props = defineProps({
    username: String,
});
</script>

<style lang="scss" scoped>
.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
    font-weight: bold;
}
</style>
