<template>
    <tr class="tbody">
        <td>{{ item.id }}</td>
        <td>{{ item.fullName }}</td>
        <td>{{ item.position }}</td>
        <td class="assistants__list">
            <ul>
                <li v-for="assistant in item.assistance" :key="assistant.id">
                    {{ assistant.fullName }} - {{ assistant.position }}
                </li>
            </ul>
        </td>
        <td>
            <img src="/js/assets/img/refactor.png" class="action-icon " alt="" >
        </td>
        <td>
            <img src="/js/assets/img/delete.png" alt="" @click="$emit('deleteGuest', item.id)">
        </td>
    </tr>
</template>

<script>
export default {
    props: {
        item: {
            type: Object,
            required: true
        }
    }
    ,emits: ['deleteGuest']
};
</script>

<style scoped>
.tbody {
    color: black;
    font-size: 16px;
    font-weight: 600;

    ul{
        padding: 0;
        width: 80%;
        li{
            list-style-type: none;
        }
    }
}


.guest-list th {
    color: #666;
    text-align: left;
}

.guest-list td {
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.guest-list tr:last-child td {
    border-bottom: none;
}

.guest-list td, .guest-list td /deep/ td {
    border-bottom: 1px solid #ddd;
    text-align: left;
}
.action-icon {
    margin-right: 10px; /* Добавляем отступ справа */
}

</style>
