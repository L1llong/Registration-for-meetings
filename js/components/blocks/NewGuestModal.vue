<template>
    <div v-show="hidden" class="modal-guest-page">
        <div class="modal-guest-page__content modal-content">
            <img
                src="/js/assets/img/exit.png"
                class="modal-content__img"
                @click="$emit('toggleHidden')"
            >
            <h1 class="modal-content__title">
                Новый гость
            </h1>
            <div class="modal-content__input">
                <input
                    v-model="newGuest.fullName"
                    type="text"
                    placeholder="ФИО"
                    class="modal-content__input-name"
                >
            </div>
            <div class="modal-content__input">
                <input
                    v-model="newGuest.position"
                    type="text"
                    placeholder="Должность"
                    class="modal-content__input-position"
                >
            </div>
            <div
                v-if="newGuest.fullName.length > 0 && newGuest.position.length > 0"
                class="modal-content__checkbox"
            >
                <input
                    type="checkbox"
                    class="checkbox"
                    @click="$emit('toggleCheckbox')"
                >
                <span class="checkbox__title">
                    Добавить заместителя
                </span>
            </div>
            <div
                v-if="showAssistanceForm"
                class="assistance__block"
            >
                <h2 class="assistance__block-h2">
                    Заместители
                </h2>
                <div class="assistance__block-form">
                    <div class="assistance__block-input">
                        <div class="content__input">
                            <input
                                v-model="newAssistant.fullName"
                                type="text"
                                placeholder="ФИО"
                                class="modal-content__input-name"
                            >
                        </div>
                        <div class="content__input">
                            <input
                                v-model="newAssistant.position"
                                type="text"
                                placeholder="Должность"
                                class="modal-content__input-position"
                            >
                        </div>
                    </div>
                    <div class="assistance__block-btn">
                        <button
                            :disabled="newAssistant.length === 0 || newAssistant.position.length === 0"
                            @click="addAssistance"
                        >
                            +
                        </button>
                    </div>
                </div>
                <div class="assistance__list">
                    <div
                        v-for="assistant in newGuest.assistance"
                        :key="assistant.id"
                        class="assistance__list-item"
                    >
                        <div class="assistance__list-item-name">
                            {{ assistant.fullname }}
                        </div>
                        <div>
                            -
                        </div>
                        <div class="assistance__list-item-position">
                            {{ assistant.post }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="content__btn">
                <button
                    :disabled="newGuest.fullName.length === 0 || newGuest.position.length === 0 "
                    @click="$emit('createGuest', newGuest)"
                >
                    Создать
                </button>
            </div>
        </div>
        <div
            class="modal-guest-page__bg"
            @click="$emit('toggleHidden')"
        >
        </div>
    </div>
</template>

<script setup>
import {computed, ref} from "vue";

const props = defineProps({
    hidden: Boolean,
    newGuest: Object,
    checkboxOn: Boolean,
    guests: Array,
});

const newAssistant = ref({
    fullName: '',
    position: ''
});

const addAssistance = () => {
    const newAssistantObject = {
        id: 0, // Устанавливаем id в 0 для нового помощника
        fullname: newAssistant.value.fullName,
        post: newAssistant.value.position,
    };
    props.newGuest.assistance.push(newAssistantObject);
    newAssistant.value.fullName = '';
    newAssistant.value.position = '';
};

const showAssistanceForm = computed(() => {
    return props.checkboxOn && props.newGuest.fullName.length > 0 && props.newGuest.position.length > 0;
});
</script>

<style lang="scss">
.modal-guest-page {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.modal-guest-page__bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: gray;
    opacity: 0.8;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    z-index: 0;
}

.modal-guest-page__content {
    position: relative;
    width: 25%;
    min-width: 300px;
    background-color: white;
    z-index: 1;
    margin: 6% auto;
    border-radius: 20px;
    padding-bottom: 30px;

    .modal-content__img {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .modal-content__title {
        text-align: center;
        padding-top: 20px;
    }

}

.modal-content__input {
    width: 75%;
    margin: 0 auto 15px auto;
}

.modal-content__input-position, .modal-content__input-name {
    width: 100%;
    height: 40px;
    border: none;
    background-color: #F8F1FF;
    border-radius: 5px;

    &::placeholder {
        padding-left: 16px;
    }

    &:focus {
        box-shadow: none;
        border: 1px solid #9A41FE;
    }
}

.modal-content__checkbox {
    width: 75%;
    margin: 0 auto 20px auto;
    display: flex;
    align-items: center;
    justify-content: flex-start;

    .checkbox__title {
        margin-left: 10px;
        font-size: 16px;
    }

    .checkbox {
        width: 20px;
        height: 20px;
    }
}

.content__btn {
    width: 30%;
    margin: 0 auto;
    display: flex;
    justify-content: flex-end;

    & button {
        width: 100%;
        height: 30px;
        border: none;
        border-radius: 5px;
        background-color: #9A41FE;
        color: white;
        min-width: 80px;
    }
}

.assistance__block {
    margin-top: 20px;

    .assistance__block-input {
        width: 80%;
        display: flex;
        flex-direction: column;
        row-gap: 15px;
    }

    .assistance__block-h2 {
        text-align: center;
    }

    .assistance__block-form {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 80%;
        margin: 0 auto;
    }

    .assistance__block-btn {
        & > button {
            background-color: #9A41FE;
            color: white;
            border: none;
            border-radius: 5px;
            width: 24px;
            height: 24px;
        }

    }
}

.assistance__list {
    font-size: 14px;
    width: 100%;
    margin: 20px auto;
    padding: 0;
    list-style: none;


    .assistance__list-item {
        width: 95%;
        margin: 5px auto;
        display: flex;
        align-items: center;
        justify-content: space-around;


        &:last-child {
            margin-bottom: 20px;
        }
    }
}

.assistance__list-item-position {
    text-align: center;
}

.assistance__list-item-name {
    text-align: left;
}
</style>
