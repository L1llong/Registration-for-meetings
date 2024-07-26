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
            v-for="meeting in filteredMeetings"
            :key="meeting.id"
            @click="emit('open', meeting.id)"
        >
            <td>{{ meeting.name }}</td>
            <td>{{ meeting.place }}</td>
            <td>{{ meeting.date }}</td>
            <td>{{ meeting.time }}</td>
            <td>{{ meeting.guest_count }}</td>
            <td>
                <a @click.stop :href="'/edit_meeting_' + meeting.id">
                    <img
                        src="/js/assets/img/edit.svg"
                        alt="edit"
                    >
                </a>
            </td>
            <td @click.stop="emit('delete', meeting.id)">
                <img
                    src="/js/assets/img/delete.svg"
                    alt="delete"
                >
            </td>
        </tr>
        </tbody>
    </table>
</template>

<script setup>
import {defineProps, computed} from 'vue';

const props = defineProps({
    meetings: {
        type: Array,
        default: () => []
    },
    search: {
        type: String,
        default: () => ''
    }
});

const emit = defineEmits(['delete']);

const meetings = computed(() => props.meetings);

const filteredMeetings = computed(() => {
    if (props.search === '') {
        return meetings.value;
    } else {
        return meetings.value.filter(item =>
            item.name.toLowerCase().includes(props.search.toLowerCase())
        );
    }
});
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
