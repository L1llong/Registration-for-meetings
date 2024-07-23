<template>
    <MainLayout>

    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../shared/layouts/mainLayout/MainLayout.vue";

const props = defineProps({
    users:{
        type:Array,
        default: []
    }
});
</script>


<style scoped lang="scss">

</style>
