<template>
    <button
        @click.stop="$emit('meetingRebuild')"
        class="rebuild_button"
    >
        <img
            src="/js/assets/img/return.svg"
            alt="Вернуть"
        >
    </button>
</template>

<script setup>

</script>

<style scoped lang="scss">
.rebuild_button {
    border: none;
    padding: 5px;
    background-color: transparent;

    img {
        width: 20px;
        height: 20px;
    }
}
</style>
