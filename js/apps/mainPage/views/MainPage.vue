<template>
    <MainLayout>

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


</script>

<style lang="scss">
@import "../../../assets/styles/reset.css";

</style>
