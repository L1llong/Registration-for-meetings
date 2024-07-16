<template>
    <div class="markModal">
        <div class="markModal__container">
            <h2>{{ title  }}</h2>
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps } from 'vue';
const props = defineProps({
    title: String
});

</script>

<style lang="scss">
.markModal {
    position: fixed;
    bottom: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: flex-end;
}

.markModal__container {
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 20px;
    padding: 20px;
    width: 100%;
    height: 80%;
}

hr {
    width: 10%;
    border-width: thick;
    border-color: #dddddd;
}
</style>
