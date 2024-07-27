<template>
    <div class="admin-user-list-item">
        <div class="admin-user-list-item__avatar">
            {{ showedUser.username[0] }}
        </div>
        <div class="admin-user-list-item__username">
            <label>Имя:</label>
            {{ showedUser.username }}
        </div>
        <div class="admin-user-list-item__role">
            <label>Права:</label>
            {{ userRoles }}
        </div>

        <div class="admin-user-list-item__login">
            <label>Логин:</label>
            {{ showedUser.login }}
        </div>
        <div class="admin-user-list-item__btn-block">
            <button @click="toggleModal">
                <img src="/js/assets/img/edit.svg">
            </button>
            <button @click="confirmCheck">
                <img src="/js/assets/img/delete.svg">
            </button>
        </div>
        <EditUserModal
            :isOpen="isModalOpen"
            :user="showedUser"
            @close="toggleModal"
            @updateUser="updateUser"
        />
        <ConfirmModal
            v-if="showConfirmModal"
            @cancel="confirmCheck"
            @confirm = "deleteUser"
        />
    </div>
</template>

<script setup>
import { ref, computed, watch } from "vue";
import UserApi from "../../shared/api/userApi";
import EditUserModal from "../blocks/EditUserModal.vue";
import ConfirmModal from "../../shared/common/ConfirmModal.vue";

const props = defineProps({
    user: {
        type: Object,
        required: true
    }
});
const emit = defineEmits(['deleteUser']);

const showedUser = ref({...props.user});
const isModalOpen = ref(false);
const showConfirmModal = ref(false);

const userRoles = computed(() => {
    return parseRoles(showedUser.value.role);
});

const deleteUser = async () => {
    emit("deleteUser", showedUser.value.id);
    confirmCheck();
    try {
        await UserApi.deleteUser(showedUser.value.id);
        console.log("Пользователь удален успешно");
    } catch (error) {
        console.error('Ошибка удаления:', error);
    }
};
const confirmCheck = () =>{
    showConfirmModal.value = ! showConfirmModal.value
}

const toggleModal = () => {
    isModalOpen.value = !isModalOpen.value;
};

const updateUser = async (updatedUser) => {
    toggleModal();

    let roles = 'ROLE_USER';
    if (updatedUser.admin) {
        roles += ';ROLE_ADMIN';
    }

    const updatedUserData = {
        ...updatedUser,
        role: roles
    };

    try {
        await UserApi.refactorUser(updatedUserData.id, updatedUserData);
        showedUser.value = { ...updatedUserData }; // Обновляем showedUser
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

watch(() => props.user, (newUser) => {
    showedUser.value = { ...newUser };
});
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
