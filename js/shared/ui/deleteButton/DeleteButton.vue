<template>
    <button
        @click.stop="$emit('meetingDeleted')"
        class="delete_button"
    >
        <img
            src="/js/assets/img/delete.png"
            alt="Удалить"
        >
    </button>
</template>

<script setup>

</script>

<style scoped lang="scss">
.delete_button {
    border: none;
    background-color: transparent;
    color: red;
    display: block;

    img {
        height: 20px;
        width: 20px;
    }
}
</style>
