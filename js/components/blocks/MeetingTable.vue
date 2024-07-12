<template>
    <table>
        <thead>
        <tr>
            <th>Название</th>
            <th>Место</th>
            <th>Дата</th>
            <th>Начало</th>
            <th>Количество гостей</th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <tr
            v-for="template in filteredTemplates"
            :key="template.id"
            @click.self="open(template.id)"
        >
            <td>{{ template.name }}</td>
            <td>{{ template.place }}</td>
            <td>{{ template.date }}</td>
            <td>{{ template.start }}</td>
            <td>{{ template.guest_count }}</td>
            <td>
                <a href="#">
                    <img src="/js/assets/img/edit.svg" alt="edit">
                </a>
            </td>
            <td @click="emit('delete', template.id)">
                <img src="/js/assets/img/delete.svg" alt="delete">
            </td>
        </tr>
        </tbody>
    </table>
</template>

<script setup>
import { defineProps, computed } from 'vue';

const props = defineProps({
    templates: {
        type: Array,
        default: () => []
    },
    search: {
        type: String,
        default: () => ''
    }
});

const emit = defineEmits(['delete']);

const templates = computed(() => props.templates);

const filteredTemplates = computed(() => {
    if (props.search === '') {
        return templates.value;
    } else {
        return templates.value.filter(item =>
            item.name.toLowerCase().includes(props.search.toLowerCase())
        );
    }
});

const open = ($templateId) => {
    const url = '/templs/meeting_' + $templateId;
    window.open(url, '_blank');
    window.location.reload()
}
</script>

<style scoped lang="scss">
table {
    width: 100%;
    thead tr {
        color: #CFCED4;
        display: grid;
        grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
        margin-bottom: 20px;
    }
    tbody tr {
        text-align: center;
        display: grid;
        grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
        padding-bottom: 20px;
        padding-top: 20px;
        border-top: #CFCED4 solid 1px;
        transition: 0.3s;
        cursor: pointer;
        img {
            height: 24px;
            width: 21px;
            cursor: pointer;
        }
    }
    tbody tr:hover {
        background-color: #EFEBF4;
    }
}
</style>
