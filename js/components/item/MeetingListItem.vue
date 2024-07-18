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
                        @meetingDeleted="deleteMeeting"
                    />
                </div>

                <div v-if="currentTab==='basket'">
                    <RestoreButton
                    @meetingRebuild="rebuildMeeting"
                    />
                    <DeleteButton
                        @meetingDeleted="deleteMeeting"
                    />
                </div>

                <div v-if="currentTab==='completed'">
                    <DeleteButton
                        @meetingDeleted="deleteMeeting"
                    />
                </div>

            </span>
            <EllipsisButton
                v-else
                @togglePopup="togglePopup"
            />
        </td>

        <ItemModalBlock
            :meetingId="meeting.id"
            :isVisible="isPopupVisible"
            @deleteMeeting="deleteMeeting"
        />
    </tr>
</template>

<script setup>
import {ref, computed} from 'vue';
import axios from 'axios';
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

const emit = defineEmits(['toggleSelect', 'meetingDeleted']);

const isPopupVisible = ref(false);

const togglePopup = () => {
    isPopupVisible.value = !isPopupVisible.value;
};

const rebuildMeeting = () => {
    // ЗДЕСЬ БУДЕТ AJAX для восстановления
};

const deleteMeeting = async () => {
    try {
        await MeetingsApi.deleteMeeting(props.meeting.id);
        emit('meetingDeleted', props.meeting.id);
    } catch (error) {
        alert("Ошибка удаления");
    }
};

const openMeetingDetails = () => {
    window.location.href = `/main_page/meeting_${props.meeting.id}`;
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
.item__btn-values{
    display: flex;
    justify-content: space-around;
    div{
        display: flex;
        align-items: center;
        gap: 20px;
    }
}
</style>
