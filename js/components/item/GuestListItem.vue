<template>
    <tr class="guest-list-item">
        <td class="guest-list-item__cell">{{ item.id }}</td>
        <td class="guest-list-item__cell">{{ item.fullName }}</td>
        <td class="guest-list-item__cell">{{ item.position }}</td>
        <td class="guest-list-item__assistance assistance">
            <ul class="assistance__ul">
                <li class="assistance__ul-item" v-for="assistant in item.assistance" :key="assistant.id">
                    {{ assistant.fullName }} - {{ assistant.position }}
                </li>
            </ul>
        </td>
        <td class="guest-list-item__cell">
            <img src="/js/assets/img/refactor.png" class="action-icon" alt="">
        </td>
        <td class="guest-list-item__cell">
            <img src="/js/assets/img/delete.png" alt="" @click="$emit('deleteGuest', item.id)">
        </td>
    </tr>
</template>

<script setup>
const props = defineProps({
    item: {
        type: Object,
        required: true
    }
});
const emit = defineEmits(['deleteGuest']);
</script>

<style lang="scss">
.guest-list-item__cell {
    padding: 0;
    text-align: left;
}
.assistance {
    color: black;
    font-size: 16px;
    font-weight: 600;

    .assistance__ul {
        padding: 0;
        width: 80%;

        .assistance__ul-item {
            list-style-type: none;
        }
    }
}

.action-icon {
    margin-right: 10px;
    cursor: pointer;
}
.guest-list-item {

}
.guest-list-item:hover{
    border-top: #EFEBF4 solid 1px;
}

</style>
