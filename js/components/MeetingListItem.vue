<template>
    <tr class="meeting-list-item">
        <div class="meeting-list-item__block">
            <td class="meeting-list-item__input">
                <input class="item__input-checkbox" type="checkbox">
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
                {{ meeting.startTime }}
            </td>
            <td>
                {{ meeting.guestsCount }}
            </td>
            <td class="meeting-list-item__btn">
                <img class="item__btn-img" src="/js/assets/img/ellipsis.svg" alt="..." @click="togglePopup">
            </td>
        </div>

        <div  @click="togglePopup" v-if="isPopupVisible" class="item-modal-block">
            <a :href="`/edit?id=${meeting.id}`"  class="item-modal-block__link">
                <img src="/js/assets/img/pen.svg" alt="Редактировать">
                <span>Редактировать</span>
            </a>
            <a :href="`/mark?id=${meeting.id}`" @click.prevent="markGuests" class="item-modal-block__link">
                <img src="/js/assets/img/check-mark.svg" alt="Отметить">
                <span>Отметить гостей</span>
            </a>
            <a href="#" class="item-modal-block__link">
                <img src="/js/assets/img/printer.svg" alt="Печать">
                <span>Распечатать</span>
            </a>
            <a href="#" class="item-modal-block__link" @click.prevent="deleteMeeting">
                <img src="/js/assets/img/delete-black.svg" alt="Удалить">
                <span>Удалить</span>
            </a>
        </div>
    </tr>
</template>
<script setup>
import { ref } from 'vue';

const props = defineProps({
    meeting: {
        type: Object,
        required: true
    }
});

const isPopupVisible = ref(false);

const togglePopup = () => {
    isPopupVisible.value = !isPopupVisible.value;
};

const printMeeting = () => {
    // Логика для печати собрания
    console.log('Распечатать собрание', props.meeting.id);
};

const deleteMeeting = async () => {
    try {
        await axios.delete(`/api/meetings/${props.meeting.id}`);
        console.log('Собрание удалено', props.meeting.id);
        // Дополнительная логика после удаления, например, обновление списка собраний
    } catch (error) {
        console.error('Ошибка при удалении собрания', error);
    }
};
</script>

<style scoped lang="scss">
.meeting-list-item {
    position: relative;
}

.meeting-list-item__input {
    width: 5%;
}

.meeting-list-item__name {
    width: 20%;
}

.item__input-checkbox {
    width: 20px;
    height: 20px;
}

.item__btn-img {
    width: 25px;
    height: 25px;
    cursor: pointer;
}

.item-modal-block {
    position: absolute;
    right: -120px;
    top: -60px;
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    padding: 10px;
    z-index: 1000;

    a {
        display: flex;
        align-items: center;
        gap:10px;
        margin-top: 10px;
        text-decoration: none;
        color: #333;

        &:hover {
            background-color: #f0f0f0;
        }
    }
}
</style>
