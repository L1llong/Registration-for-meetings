<template>
    <tr
        class="meeting-list-item"
        @click="openMeetingDetails"
    >
        <td class="meeting-list-item__input">
            <input
                class="item__input-checkbox"
                type="checkbox"
                :checked="isSelected"
                @change="$emit('toggleSelect')"
                @click.stop
            >
        </td>
        <td class="meeting-list-item__name">
            {{ meeting.name }}
        </td>
        <td>
            {{ meeting.place }}
        </td>
        <td>
            {{ meeting.date }}
        </td>
        <td>
            {{ meeting.time }}
        </td>
        <td>
            {{ meeting.guest_count }}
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
                        @meeting-deleted="deleteMeeting"
                    />
                </div>

                <div v-else-if="currentTab==='basket'">
                    <RestoreButton
                        @meeting-rebuild="rebuildMeeting"
                    />
                    <DeleteButton
                        @meeting-deleted="deleteMeeting"
                    />
                </div>

                <div v-else-if="currentTab==='completed'">
                    <DeleteButton
                        @meeting-deleted="deleteMeeting"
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
            @delete-meeting="deleteMeeting"
            @toggle-popup="togglePopup"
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

const emit = defineEmits(['toggleSelect', 'meeting-deleted', 'meeting-rebuild']);

const isPopupVisible = ref(false);

const togglePopup = () => {
    isPopupVisible.value = !isPopupVisible.value;
};

const rebuildMeeting = async () => {
    emit('meeting-rebuild', props.meeting.id);
    try {
        await MeetingsApi.rebuildAllMeetings([props.meeting.id]);
    } catch (error) {
        console.error('Ошибка обновления одного:', error);
    }
};
const deleteMeeting = async () => {
    emit('meeting-deleted', props.meeting.id);
    try {
        await MeetingsApi.deleteMeetings([props.meeting.id]);
    } catch (error) {
        console.error('Ошибка удаления одного:', error);
    }
};


const openMeetingDetails = () => {
    if (currentTab.value === null) {
        window.location.href = `/mark/${props.meeting.id}`;
    }
    window.location.href = `/main_page/meeting_${props.meeting.id}`
};

const hasQueryParams = computed(() => {
    return window.location.search !== '';
});

const currentTab = computed(() => {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('tab');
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
</style>
