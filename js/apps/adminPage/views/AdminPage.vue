<template>
    <MainLayout :username="username" :isAdmin="isAdmin">
        <div class="admin-page">
            <RegistrationUserForm
                @new-user="addUser"
            />
            <AdminUserList
                :users="localUsers"
                @delete-user="sortUsers"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
import RegistrationUserForm from "../../../components/forms/RegistrationUserForm.vue";
import AdminUserList from "../../../components/blocks/AdminUserList.vue";
import {ref} from "vue";

const props = defineProps({
    users: {
        type: Array,
        default: []
    },
    username: String,
    isAdmin: Boolean,
});
const localUsers = ref([...props.users])
const addUser = (newUser, isAdmin) => {
    let id = localUsers.value.length + 1;
    const newUserAdd = {
        id: id,
        login: newUser.login,
        username: newUser.username,
        password: newUser.password,
        role: newUser.isAdmin ?  'ROLE_ADMIN,ROLE_USER':'ROLE_USER',
    };
    console.log(newUserAdd.role)
    localUsers.value.push(newUserAdd);
};
const sortUsers = (id) => {
    localUsers.value = localUsers.value.filter(user => user.id !== id);
};
</script>


<style scoped lang="scss">
.admin-page {
    margin-top: 50px;
    display: grid;
    grid-template-columns: 50% 50%;
}
</style>
