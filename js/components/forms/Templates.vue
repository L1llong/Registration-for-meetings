<template>
    <aside>
        <h1>
            Шаблоны
        </h1>
        <div
            v-for="template in props.templates"
            :key="template.id"
            class="templates__item"
            @click="emit('open', template.id)"
        >
            <img
                src="/js/assets/img/eyes.svg"
                alt=""
            >
            <span class="templates__name">
                {{ template.name }}
            </span>
        </div>
    </aside>
</template>


<script setup>
import { defineProps } from 'vue';

const props = defineProps({
    templates: {
        type: Array,
        default: () => []
    },
});

const emit = defineEmits(['open']);
</script>


<style scoped lang="scss">
aside {
    border: solid 1px #dddddd;
    border-radius: 5px;
    text-underline-offset: 4px;
    overflow-y: auto;
}

.templates__item {
    display: flex;
    align-items: center;
    padding: 10px;
    border: solid 1px #dddddd;
    cursor: pointer;
    margin-bottom: 10px;
}

.templates__name {
    margin-left: 10px;
}
</style>
