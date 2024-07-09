<template>
    <MainLayout>
    </MainLayout>
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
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


</style>
