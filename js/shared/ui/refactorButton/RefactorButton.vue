<template>
    <a
        class="refact_button"
        :href="`/edit_meeting_${id}`"
        @click.stop
    >
        <img
            src="/js/assets/img/edit.svg"
            alt="Редактировать"
        >
    </a>
</template>

<script setup>
const props = defineProps({
    id: {
        type: Number
    }
});
</script>

<style scoped lang="scss">
.refact_button {
    text-decoration: none;
    color: black;
    background-color: transparent;
}
</style>
