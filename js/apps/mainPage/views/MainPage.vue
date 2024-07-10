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

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";
</style>
