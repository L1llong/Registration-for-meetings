<template>
    <div class="meeting-list">
        <table
            v-if="meetings.length > 0"
            class="meeting-list__table"
        >
            <thead>
            <tr class="meeting-list__table-header">
                <th class="table-title table-header__input">
                    <input
                        type="checkbox"
                        :checked="selectedItems.length === meetings.length"
                        class="table-header__input-checkbox"
                        @change="toggleSelectAll"
                    >
                </th>
                <th class="table-title" @click="sortBy('name')">
                    <div class="table-title__elem-name">
                        <div>
                            Название
                        </div>
                        <div>
                            <img
                                src="/js/assets/img/sort-arrows.svg"
                                alt=""
                            >
                        </div>
                    </div>
                </th>
                <th
                    class="table-title"
                    @click="sortBy('place')"
                >
                    <div class="table-title__elem-place">
                        <div>
                            Место
                        </div>
                        <div>
                            <img
                                src="/js/assets/img/sort-arrows.svg"
                                alt=""
                            >
                        </div>
                    </div>
                </th>
                <th
                    class="table-title"
                    @click="sortBy('date')"
                >
                    <div class="table-title__elem-date">
                        <div>
                            Дата
                        </div>
                        <div>
                            <img
                                src="/js/assets/img/sort-arrows.svg"
                                alt=""
                            >
                        </div>
                    </div>
                </th>
                <th class="table-title">
                    Начало
                </th>
                <th class="table-title">
                    Гости
                </th>
            </tr>
            </thead>
            <tbody>
            <MeetingListItem
                v-for="meeting in sortedMeetings"
                :key="meeting.id"
                :meeting="meeting"
                :is-selected="selectedItems.includes(meeting.id)"
                @toggle-select="toggleSelectItem(meeting.id)"
                @meeting-deleted="$emit('meetingDeleted', $event)"
                @meeting-rebuild="$emit('meetingRebuild', $event)"
                @meeting-stoped="$emit('meetingStoped', $event)"
                />
            </tbody>
        </table>
        <h2
            v-else
            class="meeting-list__empty"
        >
            Похоже, таких собраний еще нет
        </h2>

        <ModalMeetingList
            :isVisible="isPopupVisible"
            :selectedItemsCount="selectedItems.length"
            :currentTab="currentTab"
            @closePopup="isPopupVisible = false"
            @recoverSelected="recoverSelected"
            @deleteSelected="deleteSelected"
        />
    </div>
</template>

<script setup>
import {ref, watchEffect, computed} from 'vue';
import MeetingListItem from "../item/MeetingListItem.vue";
import MeetingsApi from "../../shared/api/meetingsApi";
import ModalMeetingList from "./ModalMeetingList.vue";

const props = defineProps({
    meetings: {
        type: Array,
        required: true
    },
});
const emit = defineEmits(['allMeetingsDeleted', 'allMeetingsRebuild', 'meetingDeleted', 'meetingRebuild','meetingStoped']);

const sortByField = ref('');
const sortOrder = ref('asc');
const selectedItems = ref([]);
const isPopupVisible = ref(false);

const deleteSelected = async () => {
    emit('allMeetingsDeleted', selectedItems.value);

    try {
        await MeetingsApi.deleteMeetings(selectedItems.value);
        selectedItems.value = [];
    } catch (error) {
        console.error('Ошибка удаления всех:', error)
    }
    window.location.reload()
};

const recoverSelected = async () => {
    emit('allMeetingsRebuild', selectedItems.value);
    try {
        await MeetingsApi.rebuildAllMeetings(selectedItems.value);
        selectedItems.value = [];

    } catch (error) {
        console.error('Ошибка восстановления всех:', error)
    }
    window.location.reload()
};

watchEffect(() => {
    isPopupVisible.value = selectedItems.value.length > 0;
});

const toggleSelectAll = () => {
    if (selectedItems.value.length === props.meetings.length) {
        selectedItems.value = [];
    } else {
        selectedItems.value = props.meetings.map(meeting =>
            meeting.id);
    }
};

const toggleSelectItem = (id) => {
    if (selectedItems.value.includes(id)) {
        selectedItems.value = selectedItems.value.filter(itemId =>
            itemId !== id);
    } else {
        selectedItems.value.push(id);
    }
};


const sortBy = (field) => {
    if (sortByField.value === field) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortByField.value = field;
        sortOrder.value = 'asc';
    }
};

const currentTab = computed(() => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('tab');
});

const sortedMeetings = computed(() => {
    if (!sortByField.value) return props.meetings;
    return props.meetings.slice().sort((a, b) => {
        let aValue, bValue;
        if (sortByField.value === 'date') {
            const [aDay, aMonth, aYear] = a.date.split('-');
            const aDateString = `20${aYear}-${aMonth}-${aDay}T${a.time}`;
            aValue = Date.parse(aDateString);

            const [bDay, bMonth, bYear] = b.date.split('-');
            const bDateString = `20${bYear}-${bMonth}-${bDay}T${b.time}`;
            bValue = Date.parse(bDateString);
        } else {
            aValue = a[sortByField.value];
            bValue = b[sortByField.value];
        }
        if (aValue < bValue) return sortOrder.value === 'asc' ? -1 : 1;
        if (aValue > bValue) return sortOrder.value === 'asc' ? 1 : -1;
        return 0;
    });
});
</script>

<style scoped lang="scss">

@media (max-width: 1031px) {
    .meeting-list {
        display: unset !important;
    }

    thead {
        display: none !important;
    }

    .meeting-list__table {
        border: #CFCED4 1px solid !important;
        height: 83vh !important;
        overflow-y: auto;
    }


}

.meeting-list {
    display: flex;
    justify-content: center;
    align-items: center;
}

.meeting-list__table {
    width: 100%;

    thead tr {
        color: #CFCED4;
        display: grid;
        grid-template-columns: 10% 30% 15% 15% 13% 6% 10%;
        margin-bottom: 20px;
    }

    tbody tr {
        text-align: left;
        display: grid;
        grid-template-columns: 10% 30% 15% 15% 13% 6% 10%;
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

.table-title {
    text-align: left;
    color: #CFCED4;
    cursor: pointer;
}

.table-title__elem-name, .table-title__elem-place, .table-title__elem-date {
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-header__input-checkbox {
    width: 20px;
    height: 20px;
}

.meeting-list__empty {
    text-align: center;
    font-style: italic;
}
</style>
