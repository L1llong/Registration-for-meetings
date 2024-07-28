<template>
    <div
        v-if="isVisible"
        class="item-modal-block"
    >
        <div class="item-modal-block__close">
            <img
                src="/js/assets/img/exit.png"
                alt=""
                class="item-modal-block__close-img"
                @click.stop="togglePopup"
            >
        </div>
        <a
            :href="`/edit_meeting_${meetingId}`"
            class="item-modal-block__link"
            @click.stop
        >
            <img
                src="/js/assets/img/modal-edit.svg"
                alt="Редакт"
            >
            <span>
                Редактировать
            </span>
        </a>
        <a
            :href="`/main_page/meeting_${meetingId}`"
            class="item-modal-block__link"
            @click.stop
        >
            <img
                src="/js/assets/img/meeting-info.svg"
                alt="Просмотр"
            >
            <span>
                О собрании
            </span>
        </a>
        <a
            :href="`/document/docx/${meetingId}`"
            class="item-modal-block__link"
            @click.stop
        >
            <img
                src="/js/assets/img/word.svg"
                alt="Сохранить"
            >
            <span>
                Сохранить Word
            </span>
        </a>
        <a
            :href="`/document/pdf/${meetingId}`"
            class="item-modal-block__link"
            @click.stop
        >
            <img
                src="/js/assets/img/pdf.svg"
                alt="Сохранить"
            >
            <span>
                Сохранить PDF
            </span>
        </a>
        <button
            class="item-modal-block__link"
            @click.stop="stopMeeting"
        >
            <img
                src="/js/assets/img/meeting-end.svg"
                alt="Завершить"
            >
            <span>
                Завершить
            </span>
        </button>
        <button
            class="item-modal-block__link"
            @click.stop="deleteMeeting"
        >
            <img
                src="/js/assets/img/modal-delete.svg"
                alt="Удалить"
            >
            <span>
                Удалить
            </span>
        </button>

    </div>
</template>

<script setup>
const props = defineProps({
    meetingId: {
        type: Number,
        required: true
    },
    isVisible: {
        type: Boolean,
        required: true
    }
});

const emit = defineEmits(['deleteMeeting', 'stopMeeting']);

const deleteMeeting = () => {
    emit('deleteMeeting');
};
const stopMeeting = () => {
    emit('stopMeeting');
};
const togglePopup = () => {
    emit('togglePopup');
};
</script>

<style scoped lang="scss">
.item-modal-block {
    position: absolute;
    right: 0;
    top: -130px;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 15px;
    z-index: 1000;

    a ,button{
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        text-decoration: none;
        color: #333;
        background-color: #fff;
        border: none;
        padding: 0;

        &:hover {
            background-color: #f0f0f0;
        }
    }
}

.item-modal-block__close {
    position: relative;

    .item-modal-block__close-img {
        position: absolute;
        top: -10px;
        right: -10px;
        cursor: pointer;
    }
}
</style>
