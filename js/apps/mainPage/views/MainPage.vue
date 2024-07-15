<template>
    <MainLayout :username="props.username">
        <slot><SecondLevelHeader></SecondLevelHeader></slot>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
const props = defineProps({
    username: String,
});

import SecondLevelHeader from "../../../components/blocks/SecondLevelHeader.vue";
</script>

<style lang="scss" >
@import "../../../assets/styles/scss/reset";
</style>
