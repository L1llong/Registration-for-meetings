<template>
    <div v-show="hidden" class="refactor-guest-modal">
        <div class="refactor-guest-modal__content modal-content">
            <img
                src="/js/assets/img/exit.png"
                alt=""
                class="modal-content__img"
                @click="$emit('toggleHidden')"
            >
            <h1 class="modal-content__title">
                Редактировать гостя
            </h1>
            <div class="modal-content__input">
                <input
                    v-model="localGuest.fullname"
                    type="text"
                    placeholder="ФИО"
                    class="modal-content__input-name"
                >
            </div>
            <div class="modal-content__input">
                <input
                    v-model="localGuest.post"
                    type="text"
                    placeholder="Должность"
                    class="modal-content__input-position"
                >
            </div>
            <h2 class="modal-content__subtitle">
                Заместители
            </h2>
            <div class="modal-content__add-form">
                <div class="modal-content__input-group">
                    <div class="modal-content__input">
                        <input
                            v-model="newAssistance.fullname"
                            type="text"
                            placeholder="ФИО"
                            class="modal-content__input-name"
                        >
                    </div>
                    <div class="modal-content__input">
                        <input
                            v-model="newAssistance.post"
                            type="text"
                            placeholder="Должность"
                            class="modal-content__input-position"
                        >
                    </div>
                </div>
                <div>
                    <button
                        class="modal-content__add-btn"
                        @click="addAssistance"
                    >
                        +
                    </button>
                </div>
            </div>

            <div class="modal-content__assistance-list">
                <div
                    v-for="(assistance, index) in visibleAssistance"
                    :key="assistance.id"
                    class="modal-content__assistance-item"
                >
                    <div>
                        {{ index + 1 }}.
                        {{ assistance.fullname }}
                    </div>
                    <div>
                        <img
                            src="/js/assets/img/delete.png"
                            @click="deleteAssistance(assistance.id)">
                    </div>
                </div>
            </div>
            <div class="modal-content__btn">
                <button
                    @click="updateGuest"
                    :disabled="newAssistance.fullname.length > 0 || newAssistance.post.length > 0"
                >
                    Сохранить
                </button>
            </div>
        </div>
        <div
            class="refactor-guest-modal__bg"
            @click="$emit('toggleHidden')"
        >
        </div>
    </div>
</template>

<script setup>
import {ref, defineProps, watch, computed, toRaw} from 'vue';

const props = defineProps({
    hidden: Boolean,
    guest: Object
});

const emit = defineEmits(['toggleHidden', 'update-guest']);

const localGuest = ref({ ...props.guest });
const newAssistance = ref({
    id: 0,
    fullname: '',
    post: '',
    isDeleted: false
});

watch(() => props.guest, (newGuest) => {
    localGuest.value = { ...newGuest };
});

const deleteAssistance = (id) => {
    const index = localGuest.value.assistance.findIndex(a => a.id === id);
    if (index !== -1) {
        localGuest.value.assistance[index].isdeleted = true;
    }
};

const addAssistance = () => {
    const newAssistantObject = {
        id: 0,
        fullname: newAssistance.value.fullname,
        post: newAssistance.value.post,
        isdeleted: false
    };
    localGuest.value.assistance.push(newAssistantObject);
    newAssistance.value.fullname = '';
    newAssistance.value.post = '';
};

const deepToRaw = (obj) => {
    if (Array.isArray(obj)) {
        return obj.map(deepToRaw);
    } else if (typeof obj === 'object' && obj !== null) {
        const rawObj = {};
        for (const key in obj) {
            if (obj.hasOwnProperty(key)) {
                rawObj[key] = deepToRaw(obj[key]);
            }
        }
        return rawObj;
    }
    return obj;
};

const updateGuest = () => {
    if (newAssistance.value.fullname.length > 0 || newAssistance.value.post.length > 0) {
        addAssistance();
    }
    const rawGuest = deepToRaw(localGuest.value);
    console.log('Данные перед отправкой:', rawGuest);
    emit('update-guest', rawGuest);
};

const visibleAssistance = computed(() => {
    if (!localGuest.value.assistance) {
        return [];
    }
    return localGuest.value.assistance.filter(a => !a.isdeleted);
});
</script>

<style lang="scss">
.refactor-guest-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;

    &__bg {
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

    &__content {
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

        .modal-content__subtitle {
            text-align: center;
            margin-top: 20px;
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

        .modal-content__add-form {
            display: flex;
            align-items: center;
            width: 75%;
            margin: 0 auto;
            justify-content: space-between;

            input {
                width: 100%;
            }

            .modal-content__input-group {
                display: flex;
                flex-direction: column;
                row-gap: 15px;
                width: 90%;
            }

            .modal-content__add-btn {
                background-color: #9A41FE;
                color: white;
                border: none;
                border-radius: 5px;
                width: 24px;
                height: 24px;
            }
        }

        .modal-content__assistance-list {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;

            .modal-content__assistance-item {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 75%;
                margin: 0 auto;
            }
        }

        .modal-content__btn {
            width: 35%;
            margin: 20px auto 0 auto;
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
    }
}
</style>
