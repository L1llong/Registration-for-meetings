<template>
    <MainLayout :username="props.username">
        <slot></slot>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
const props = defineProps({
    username: String,
});

</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";
</style>
