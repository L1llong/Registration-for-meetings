<template>
    <div v-show="hidden" class="modal-guest-page">
        <div class="modal-guest-page__content modal-content">
            <img
                class="modal-content__img"
                @click="$emit('toggleHidden')"
                src="/js/assets/img/exit.png"
            >
            <h1 class="modal-content__title">
                Редактировать гостя
            </h1>
            <div class="modal-content__input">
                <input
                    type="text"
                    v-model="localGuest.fullname"
                    placeholder="ФИО"
                    class="modal-content__input-name"
                >
            </div>
            <div class="modal-content__input">
                <input
                    type="text"
                    v-model="localGuest.post"
                    placeholder="Должность"
                    class="modal-content__input-position"
                >
            </div>
            <div class="ref-guest-modal__assistance">
                <div
                    v-for="assistance in localGuest.assistance"
                    :key="assistance.id"
                    class="guest-modal__assistance-item assistance-item"
                >
                    <div>
                        {{assistance.fullname}}
                    </div>
                    <div>
                        <img
                            src="/js/assets/img/delete.png"
                            @click="deleteAssistance(assistance)">
                    </div>
                </div>
            </div>
            <div class="content__btn">
                <button
                    @click="updateGuest"
                >
                    Сохранить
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
import {ref, defineProps, watch} from 'vue';

const props = defineProps({
    hidden: Boolean,
    guest: Object
});

const emit = defineEmits(['toggleHidden', 'update-guest']);

const localGuest = ref({ ...props.guest });

watch(() => props.guest, (newGuest) => {
    localGuest.value = { ...newGuest };
});

const deleteAssistance = (assistance) => {
    const index = localGuest.value.assistance.findIndex(a => a.id === assistance.id);
    if (index !== -1) {
        localGuest.value.assistance[index].isDeleted = true;
    }
};

const updateGuest = () => {
    emit('update-guest', localGuest.value);
};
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
.ref-guest-modal__assistance{
    display: flex;
    justify-content: center;
    flex-direction: column;
    align-items: center;
}
.guest-modal__assistance-item{
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 75%;
    margin: 0 auto;
    .assistance-item__post{
        color:gray;
        font-size:14px
    }
}
</style>
