<template>
    <MainLayout></MainLayout>

</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});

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
