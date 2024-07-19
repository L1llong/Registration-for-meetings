<template>
    <div
        @click.stop="togglePopup"
        v-if="isVisible"
        class="item-modal-block"
    >
        <a :href="`/edit?id=${meetingId}`" class="item-modal-block__link" @click.stop>
            <img src="/js/assets/img/pen.svg" alt="Редактировать">
            <span>Редактировать</span>
        </a>
        <a :href="`/mark?id=${meetingId}`" class="item-modal-block__link" @click.stop>
            <img src="/js/assets/img/check-mark.svg" alt="Отметить">
            <span>Отметить гостей</span>
        </a>
        <a href="#" class="item-modal-block__link" @click.stop>
            <img src="/js/assets/img/printer.svg" alt="Печать">
            <span>Распечатать</span>
        </a>
        <a href="#" class="item-modal-block__link" @click.prevent.stop="deleteMeeting">
            <img src="/js/assets/img/delete-black.svg" alt="Удалить">
            <span>Удалить</span>
        </a>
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

const emit = defineEmits(['delete-meeting']);

const deleteMeeting = () => {
    emit('delete-meeting');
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
    padding: 10px;
    z-index: 1000;

    a {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 10px;
        text-decoration: none;
        color: #333;

        &:hover {
            background-color: #f0f0f0;
        }
    }
}
</style>
