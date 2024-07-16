<template>
    <div class="meeting-list">
        <table class="meeting-list__table">
            <thead>
            <tr class="meeting-list__table-header">
                <th class="table-title table-header__input">
                    <input type="checkbox" class="table-header__input-checkbox">
                </th>
                <th class="table-title" @click="sortBy('name')">
                    Название
                    <span v-if="sortByField === 'name' && sortOrder === 'asc'">▲</span>
                    <span v-if="sortByField === 'name' && sortOrder === 'desc'">▼</span>
                </th>
                <th class="table-title" @click="sortBy('place')">
                    Место
                    <span v-if="sortByField === 'place' && sortOrder === 'asc'">▲</span>
                    <span v-if="sortByField === 'place' && sortOrder === 'desc'">▼</span>
                </th>
                <th class="table-title">Дата</th>
                <th class="table-title">Начало</th>
                <th class="table-title">Гости</th>
            </tr>
            </thead>
            <tbody>
            <MeetingListItem v-for="meeting in sortedMeetings" :key="meeting.id" :meeting="meeting" />
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import MeetingListItem from "../MeetingListItem.vue";

const props = defineProps({
    meetings: {
        type: Array,
        required: true
    }
})

const sortByField = ref('');
const sortOrder = ref('asc');
const sortedMeetings = computed(() => {
    if (!sortByField.value) return props.meetings;
    return props.meetings.slice().sort((a, b) => {
        if (a[sortByField.value] < b[sortByField.value]) return sortOrder.value === 'asc' ? -1 : 1;
        if (a[sortByField.value] > b[sortByField.value]) return sortOrder.value === 'asc' ? 1 : -1;
        return 0;
    });
});

function sortBy(field) {
    if (sortByField.value === field) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortByField.value = field;
        sortOrder.value = 'asc';
    }
}
</script>

<style lang="scss">
.meeting-list {
    display: flex;
    justify-content: center;
    align-items: center;
}

.meeting-list__table {
    width: 80%;
    border-collapse: separate;
    border-spacing: 0 25px;
}

.table-title {
    text-align: left;
    color: #CFCED4;
}
.table-header__input-checkbox{
    width:20px;
    height: 20px;
}
</style>
