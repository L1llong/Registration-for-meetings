<template>
    <tr
        class="meeting-list-item"
        @click="openMeetingDetails"
    >
        <td class="meeting-list-item__input">
            <input
                type="checkbox"
                :checked="isSelected"
                class="item__input-checkbox"
                @change="$emit('toggleSelect')"
                @click.stop
            >
        </td>
        <td
            :class="{ 'empty-field': !meeting.name }"
            class="meeting-list-item__name"
        >
            {{ meeting.name || 'Пусто' }}
        </td>
        <td :class="{ 'empty-field': !meeting.place }">
            {{ meeting.place || 'Пусто' }}
        </td>
        <td :class="{ 'empty-field': !meeting.date }">
            {{ meeting.date || 'Пусто' }}
        </td>
        <td :class="{ 'empty-field': !meeting.time }">
            {{ meeting.time || 'Пусто' }}
        </td>
        <td :class="{ 'empty-field': !meeting.guest_count }">
            {{ meeting.guest_count || 0 }}
        </td>

        <td class="meeting-list-item__btn">
            <span
                v-if="hasQueryParams"
                class="item__btn-values"
            >
                <div v-if="currentTab==='drafts'">
                    <RefactorButton
                        :id="meeting.id"
                    />
                    <DeleteButton
                        @click.stop="showConfirmationModal('delete')"
                    />
                </div>

                <div v-else-if="currentTab==='basket'">
                    <RestoreButton
                        @click.stop="showConfirmationModal('restore')"
                    />
                    <DeleteButton
                        @click.stop="showConfirmationModal('delete')"
                    />
                </div>

                <div v-else-if="currentTab==='completed'">
                    <DeleteButton
                        @click.stop="showConfirmationModal('delete')"
                    />
                </div>

            </span>
            <EllipsisButton
                v-else
                @togglePopup="togglePopup"
            />
        </td>

        <ItemModalBlock
            :meeting-id="meeting.id"
            :is-visible="isPopupVisible"
            @delete-meeting="showConfirmationModal('delete')"
            @stop-meeting="showConfirmationModal('stop')"
            @toggle-popup="togglePopup"
        />
        <ConfirmActionByMeetingModal
            v-if="showConfirmModal"
            :action-type="actionType"
            :message="messageByInfoModal"
            @confirm="confirmAction"
            @cancel="showConfirmModal = false"
            @click.stop
        />
    </tr>
</template>

<script setup>
import {ref, computed} from 'vue';
import ItemModalBlock from "../blocks/ItemModalBlock.vue";
import MeetingsApi from "../../shared/api/meetingsApi";
import RefactorButton from "../../shared/ui/refactorButton/RefactorButton.vue";
import DeleteButton from "../../shared/ui/deleteButton/DeleteButton.vue";
import EllipsisButton from "../../shared/ui/ellipsisButton/EllipsisButton.vue";
import RestoreButton from "../../shared/ui/restoreButton/RestoreButton.vue";
import ConfirmActionByMeetingModal from "../blocks/ConfirmActionByMeetingModal.vue";

const props = defineProps({
    meeting: {
        type: Object,
        required: true
    },
    isSelected: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['toggleSelect', 'meeting-deleted', 'meeting-rebuild','meeting-stop']);

const isPopupVisible = ref(false);
const showConfirmModal = ref(false);
const actionType = ref('');

const togglePopup = () => {
    isPopupVisible.value = !isPopupVisible.value;
};

const showConfirmationModal = (type) => {
    actionType.value = type;
    showConfirmModal.value = true;
};

const confirmAction = async () => {
    showConfirmModal.value = false;
    if (actionType.value === 'delete') {
        await deleteMeeting();
    } else if (actionType.value === 'restore') {
        await rebuildMeeting();
    } else if (actionType.value === 'stop') {
        await stopMeeting();
    }
};

const rebuildMeeting = async () => {
    try {
        await MeetingsApi.rebuildAllMeetings([props.meeting.id]);
    } catch (error) {
        console.error('Ошибка обновления одного:', error);
    }
    emit('meeting-rebuild', props.meeting.id);
};

const deleteMeeting = async () => {
    isPopupVisible.value = false;
    try {
        await MeetingsApi.deleteMeetings([props.meeting.id]);
    } catch (error) {
        console.error('Ошибка удаления одного:', error);
    }
    emit('meeting-deleted', props.meeting.id);
};

const stopMeeting = async () => {
    isPopupVisible.value = false;
    try {
        await MeetingsApi.finishMeeting([props.meeting.id]);
    } catch (error) {
        console.error('Ошибка остановки:', error);
    }
    emit('meeting-stop', props.meeting.id);
};

const openMeetingDetails = () => {
    if (!hasQueryParams.value) {
        window.location.href = `/mark/${props.meeting.id}`;
    } else {
        if (currentTab.value !== 'basket') {
            window.location.href = `/main_page/meeting_${props.meeting.id}`;
        }
    }
};

const hasQueryParams = computed(() => {
    return window.location.search !== '';
});

const currentTab = computed(() => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('tab');
});

const messageByInfoModal = computed(() => {
    if (actionType.value === 'restore') {
        return 'Собрание переместится в черновики';
    } else if (actionType.value === 'delete') {
        if (currentTab.value === 'basket') {
            return 'Собрание удалится навсегда';
        } else {
            return 'Собрание переместится в корзину';
        }
    } else if (actionType.value === 'stop') {
        return 'Собрание переместится в завершенные';
    }
    return 'Что-то не так';
});
</script>

<style scoped lang="scss">

@media (max-width: 1031px) {

    .meeting-list-item {
        text-align: unset !important;
        display: grid;
        grid-template-columns: 70% 15% 15% !important;
        border: #CFCED4 1px solid;
        border-radius: 10px;
        padding: 30px 10px !important;
        background: #F0F0F3;
        margin-bottom: 80px;
        max-width: 940px;
        align-items: center;
        margin-top: 50px;

        td:nth-child(2) {
            word-wrap: break-word;
            white-space: normal;
            width: 100%;
        }

        td:nth-child(4),
        td:nth-child(5) {
            font-size: 32px;
            height: fit-content;
            width: fit-content;
            margin: auto;
        }

        td:nth-child(1),
        td:nth-child(3),
        td:nth-child(6),
        td:nth-child(7) {
            display: none;
        }
    }
}

.meeting-list-item {
    position: relative;
    cursor: pointer;

    td:not(:last-child) {
        padding: 2px;
    }
}

.item__input-checkbox {
    width: 20px;
    height: 20px;
}

.meeting-list-item__btn {
    display: flex;
    justify-content: right;
    gap: 10px;
    padding: 0 5px;
}

.item__btn-values {
    display: flex;
    justify-content: space-around;

    div {
        display: flex;
        align-items: center;
        gap: 20px;
    }
}

.empty-field {
    color: gray;
}
</style>
