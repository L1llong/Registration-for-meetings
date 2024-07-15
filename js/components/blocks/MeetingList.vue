<template>
    <div class="meeting-list">
        <table class="meeting-list__table">
            <thead>
            <tr class="meeting-list__table-header">
                <th class="table-title table-header__input">
                    <input type="checkbox" class="table-header__input-checkbox">
                </th>
                <th class="table-title">Название</th>
                <th class="table-title">Место</th>
                <th class="table-title">Дата</th>
                <th class="table-title">Начало</th>
                <th class="table-title">Гости</th>
            </tr>
            </thead>
            <tbody>
            <MeetingListItem v-for="meeting in meetings" :key="meeting.id" :meeting="meeting" />
            </tbody>
        </table>
    </div>
</template>

<script setup>
import {ref} from 'vue';
import MeetingListItem from "../MeetingListItem.vue";

const props = defineProps({
    meetings: {
        type: Array,
        required: true
    }
})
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
