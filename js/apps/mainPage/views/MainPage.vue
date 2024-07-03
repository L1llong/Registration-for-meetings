<template>
    <div class="main-page">
        Hello World
    </div>
    <p>{{ props.number }}</p>
</template>

<script setup>
const props = defineProps({
    number: Number,
});

console.log(props);
</script>

<style lang="scss" scoped>
.main-page {
    font-size: 14px;
}
</style>
