<template>
    <tr class="meeting-list-item">
        <td class="meeting-list-item__input">
            <input class="item__input-checkbox"
                   type="checkbox"
                   :checked="isSelected"
                   @change="toggleSelect"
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
            {{ meeting.startTime }}
        </td>
        <td>
            {{ meeting.guestsCount }}
        </td>
        <td class="meeting-list-item__btn">
            <span class="item__btn-values" v-if="hasQueryParams">
                <template
                    v-if="currentTab === 'drafts'"
                >
                    <a class="refact_button" :href="`/edit?id=${meeting.id}`">
                        <img src="/js/assets/img/pen.svg" alt="Редактировать">
                    </a>
                </template>
                <template
                    v-else-if="currentTab === 'basket'"
                >
                    <button
                        class="rebuild_button"
                        @click="rebuildMeeting"
                    >
                        Вернуть
                    </button>
                </template>
                <template
                    v-else-if="currentTab === 'completed'"
                >
                    <button
                        class="delete_button"
                        @click="deleteMeeting"
                    >
                        <img src="/js/assets/img/delete.png" alt="Редактировать">
                    </button>
                </template>
            </span>

            <img
                v-else
                class="item__btn-img"
                src="/js/assets/img/ellipsis.svg"
                alt="..."
                @click="togglePopup"
            >
        </td>

        <div
            @click="togglePopup"
            v-if="isPopupVisible"
            class="item-modal-block"
        >
            <a :href="`/edit?id=${meeting.id}`" class="item-modal-block__link">
                <img src="/js/assets/img/pen.svg" alt="Редактировать">
                <span>Редактировать</span>
            </a>
            <a :href="`/mark?id=${meeting.id}`" class="item-modal-block__link">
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
import { ref, computed } from 'vue';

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

const emit = defineEmits(['toggleSelect']);

const isPopupVisible = ref(false);

const togglePopup = () => {
    isPopupVisible.value = !isPopupVisible.value;
};

const toggleSelect = () => {
    emit('toggleSelect');
};

const rebuildMeeting = () => {
    // ЗДЕСЬ БУДЕТ AJAX
};

const deleteMeeting = async () => {
    try {
        await axios.delete(`/api/meetings/${props.meeting.id}`);
        console.log('Собрание удалено', props.meeting.id);
    } catch (error) {
        console.error('Ошибка при удалении собрания', error);
    }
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
    td:not(:last-child) {
        padding: 2px;
    }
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

.refact_button {
    text-decoration: none;
    color: black;
}

.delete_button {
    border: none;
    background-color: #fff;
    color: red;
    img{
        height: 20px;
        width: 17px;
    }

}

.rebuild_button {
    border: none;
    background-color: #fff;
    color: green;
    padding: 0;
    img{
        width: 27px;
        height: 27px;
    }
}
.item-modal-block__exit{
    position: absolute;
    right: 5px;
    top: 5px;
}
.meeting-list-item__btn{
    display: flex;
    justify-content: right;
    gap: 10px;
}

</style>
