<template>
    <img
        @click.stop="$emit('togglePopup')"
        class="item__btn-img"
        src="/js/assets/img/ellipsis.svg"
        alt="..."
    >
</template>

<script setup>
const emit = defineEmits(['togglePopup']);
</script>

<style scoped lang="scss">
.item__btn-img {
    width: 25px;
    height: 25px;
    cursor: pointer;
    background-color: transparent;

}
</style>
