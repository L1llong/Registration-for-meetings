<template>
    <MainLayout>
        <div>
            <h1>
                Предпросмотр
            </h1>
            <h2>
                Тут будет документ .html
            </h2>
        </div>
    </MainLayout>
</template>

<script setup>
import {defineProps, ref} from 'vue';
import MainLayout from "../../../components/blocks/MainLayout.vue";

const props = defineProps({
    username: String,
});

const text = ref('');

const saveDocument = (format) => {

}
</script>

<style scoped lang="scss">
@import "../../../assets/styles/reset.css";

</style>
