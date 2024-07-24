<template>
    <div class="admin-user-list-item">
        <div class="admin-user-list-item__avatar">
            {{ user.username[0] }}
        </div>
        <div class="admin-user-list-item__username">
            <label>Имя:</label>
            {{ user.username }}
        </div>
        <div class="admin-user-list-item__role">
            <label>Права:</label>
            {{ userRoles }}
        </div>

        <div class="admin-user-list-item__login">
            <label>Логин:</label>
            {{ user.login }}
        </div>
        <div class="admin-user-list-item__btn-block">
            <button @click="openModal">
                <img src="/js/assets/img/edit.svg">
            </button>
            <button @click="deleteUser">
                <img src="/js/assets/img/delete.svg">
            </button>
        </div>
        <EditUserModal
            :isOpen="isModalOpen"
            :user="user"
            @close="closeModal"
            @updateUser="updateUser"
        />
    </div>
</template>

<script setup>
import { ref, computed } from "vue";
import UserApi from "../../shared/api/userApi";
import EditUserModal from "../blocks/EditUserModal.vue";
import GuestsApi from "../../shared/api/guestsApi";

const props = defineProps({
    user: {
        type: Object,
    }
});

const emit = defineEmits(['deleteUser', 'updateUser']);

const userRoles = computed(() => {
    return parseRoles(props.user.role);
});

const deleteUser = async () => {
    emit("deleteUser", props.user.id);
    try {
        await UserApi.deleteUser(props.user.id);
        console.log("Пользователь удален успешно");
    } catch (error) {
        console.error('Ошибка удаления:', error);
    }
};

const isModalOpen = ref(false);

const openModal = () => {
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const updateUser = async (updatedUser) => {
    isModalOpen.value=! isModalOpen.value;
    console.log('Полученные данные для обновления:', updatedUser);
    try {
        await UserApi.refactorUser(updatedUser.id, updatedUser);
        const index = props.guest_list.findIndex(item => item.id === updatedUser.id);
        if (index !== -1) {
            props.guest_list[index] = updatedGuest;
        }
    } catch (error) {
        console.error('Ошибка при обновлении данных о юзере:', error);
    }
};
const parseRoles = (rolesString) => {
    if (!rolesString) return '';
    return rolesString.split(';')
        .map(role => role.trim().replace('ROLE_', ''))
        .join(', ');
};
</script>

<style scoped lang="scss">
.admin-user-list-item {
    border-radius: 10px;
    width: 90%;
    padding: 10px;
    position: relative;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);

    .admin-user-list-item__avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #9A41FE;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .admin-user-list-item__role,
    .admin-user-list-item__login,
    .admin-user-list-item__username {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        margin-top: 5px;

        label {
            margin-bottom: 2px;
            color: gray;
            font-size: 14px;
        }
    }

    .admin-user-list-item__role {
        position: absolute;
        bottom: 10px;
        right: 10px;
    }
    .admin-user-list-item__btn-block{
        position: absolute;
        top:10px;
        right: 10px;
        display: flex;
        align-items: center;
        button{
            border:none;
            background-color:white;
        }
    }
}
</style>
