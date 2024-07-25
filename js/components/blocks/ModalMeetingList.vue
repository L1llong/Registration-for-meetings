<!-- ModalPopup.vue -->
<template>
    <div v-if="isVisible" class="popup">
        <span class="popup__close" @click="closePopup">
            <img
                src="/js/assets/img/exit.png"
                alt=""
            >
        </span>
        <div class="popup-content">
            <span>
                Выбрано собраний: {{ selectedItemsCount }}
            </span>
            <div
                v-if="currentTab === 'basket'"
                class="popup-content__basket"
            >
                <button
                    class="popup-content__recover-btn"
                    @click="recoverSelected"
                >
                    Восстановить
                </button>
                <button
                    class="popup-content__delete-btn"
                    @click="deleteSelected"
                >
                    Удалить
                </button>
            </div>
            <button
                v-else
                class="popup-content__delete-btn"
                @click="deleteSelected"
            >
                Удалить
            </button>
        </div>
    </div>
</template>

<script setup>
import {computed} from 'vue';

const props = defineProps({
    isVisible: {
        type: Boolean,
        required: true
    },
    selectedItemsCount: {
        type: Number,
        required: true
    },
    currentTab: {
        type: String,
        required: true
    }
});

const emit = defineEmits(['closePopup', 'recoverSelected', 'deleteSelected']);

const closePopup = () => {
    emit('closePopup');
};

const recoverSelected = () => {
    emit('recoverSelected');
};

const deleteSelected = () => {
    emit('deleteSelected');
};
</script>

<style scoped lang="scss">
.popup {
    position: fixed;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 32%;
    border-radius: 15px;
    background-color: white;
    border: 1px solid #ccc;
    box-shadow: 0 -5px 10px rgba(0, 0, 0, 0.1);
    z-index: 1;
}

.popup-content {
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: space-around;

    .popup-content__delete-btn {
        border: none;
        background-color: #FFF0F1;
        color: #FF949A;
        border-radius: 5px;
        padding: 10px 20px;
        cursor: pointer;
    }

    .popup-content__recover-btn {
        border: none;
        background-color: #D1FEC1;
        color: #04CA3C;
        border-radius: 5px;
        padding: 10px 20px;
        cursor: pointer;
        margin-right: 10px;
    }
}

.popup__close {
    position: absolute;
    top: 5px;
    right: 5px;
    cursor: pointer;
    font-size: 20px;
}
</style>
