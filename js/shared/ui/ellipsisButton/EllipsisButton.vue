<template>
    <img
        src="/js/assets/img/ellipsis.svg"
        alt="..."
        class="item__btn-img"
        @click.stop="$emit('togglePopup')"
    >
</template>

<script setup>
const emit = defineEmits(['togglePopup']);
</script>

<style scoped lang="scss">
.item__btn-img {
    width: 28px;
    height: 28px;
    cursor: pointer;
    background-color: transparent;

}
</style>
