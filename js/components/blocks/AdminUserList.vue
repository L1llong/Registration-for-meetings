<template>
<div class="admin-user-list">
    <h2>
        Список пользователей
    </h2>
    <div
        v-if="users.length>0"
        class="admin-user-list__container"
    >
        <AdminUserListItem
            v-for="user in users"
            :user="user"
            @delete-user="$emit('deleteUser', $event)"
        />
    </div>
    <div
        v-else
        class="users-empty"
    >
        <div class="users-empty__top">
            Пользователей пока нет
        </div>
        <div class="users-empty__bottom">
            Добавьте их в окне слева
        </div>
    </div>
</div>
</template>

<script setup>
import AdminUserListItem from "../item/AdminUserListItem.vue";

const props=defineProps({
    users:{
        type:Object,
        default:[]
    },
});
const emit = defineEmits(['deleteUser','updateUser']);
</script>

<style scoped lang="scss">
.admin-user-list{
    h2{
        text-align: center;
    }
}
.admin-user-list__container{
    padding: 20px;
    max-height: 1000px;
    overflow: auto;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    row-gap:20px
}
.users-empty{
    margin-top: 100px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    .users-empty__top{
        font-size: 20px;
        margin-bottom: 15px;
    }
    .users-empty__bottom{
        color: #77767E
    }
}
</style>
