<template>
    <div v-if="isOpen" class="edit-user-modal">
        <div class="modal-overlay" @click="closeModal">
            <div class="modal-content" @click.stop>
                <button
                    class="close-btn"
                    @click="closeModal">
                    <img src="/js/assets/img/exit.png">
                </button>
                <div class="edit-profile-form">
                    <DefaultForm>
                        <div class="edit-container">
                            <div>
                                <h2>Редактирование профиля</h2>

                                <label for="login">
                                    <b>
                                        Логин
                                    </b>
                                </label>
                                <input type="text" placeholder="Введите логин" name="login" id="login" v-model="editedUser.login" required>

                                <label for="username">
                                    <b>
                                        Имя
                                    </b>
                                </label>
                                <input type="text" placeholder="Введите имя" name="username" id="username" v-model="editedUser.username" required>
                                <span class="make-admin">
                                    <input
                                        v-model="editedUser.admin"
                                        type="checkbox"
                                        class="make-admin__input"
                                    >
                                    <label
                                        v-if="editedUser.admin"
                                        for="checkbox"
                                    >
                                        Удалить право администратора
                                    </label>
                                    <label
                                        v-else
                                        for="checkbox"
                                    >
                                        Сделать администратором
                                    </label>
                                </span>
                                <button
                                    type="submit"
                                    class="edit-btn"
                                    @click="updateUser"
                                >
                                    Сохранить
                                </button>
                            </div>
                        </div>
                    </DefaultForm>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, defineProps, defineEmits, toRaw, watch } from "vue";
import DefaultForm from "../forms/DefaultForm.vue";

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    user: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(['close', 'updateUser']);

const editedUser = ref({
    id: props.user.id,
    login: props.user.login,
    username: props.user.username,
    admin: props.user.role.includes('ROLE_ADMIN')
});

watch(() => props.user, (newUser) => {
    editedUser.value = {
        id: newUser.id,
        login: newUser.login,
        username: newUser.username,
        admin: newUser.role.includes('ROLE_ADMIN')
    };
});

const updateUser = async () => {
    emit('updateUser', toRaw(editedUser.value));
};

const closeModal = () => {
    emit('close');
};
</script>

<style scoped lang="scss">
.edit-user-modal {
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
    }

    .edit-container div {
        h2 {
            text-align: center;
        }
        width: 350px;
        border-radius: 20px;
        border: 1px solid #b6b6b6;
        display: flex;
        flex-direction: column;
        align-items: center;
        top: 25%;
        padding: 16px;
        box-shadow: 0 3px 5px grey;
    }

    .make-admin {
        display: flex;
        align-items: center;
        gap: 10px;

        .make-admin__input {
            width: 20px;
            height: 20px;
        }
    }
}
</style>
