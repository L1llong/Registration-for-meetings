<template>
<div class="admin-user-list">
    <h2>
        Список пользователей
    </h2>
    <div class="admin-user-list__container">
        <AdminUserListItem
            v-for="user in users"
            :user="user"
            @delete-user="$emit('deleteUser', $event)"
        />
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
const emit = defineEmits(['deleteUser']);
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
    row-gap:20px
}
</style>
