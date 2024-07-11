<template>
    <tr class="tbody">
        <td>{{ item.id }}</td>
        <td>{{ item.fullName }}</td>
        <td>{{ item.position }}</td>
        <td>
            <ul>
                <li v-for="assistant in item.assistance" :key="assistant.id">
                    {{ assistant.fullName }} - {{ assistant.position }}
                </li>
            </ul>
        </td>
        <td>
            <img src="/js/assets/img/delete.png" alt="" @click="$emit('deleteGuest', item)">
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
};
</script>

<style scoped>
.tbody {
    color: black;
    font-size: 16px;
    font-weight: 600;
}

.guest-list-container {
    width: 80%;
    margin: 0 auto;
}

.guest-list {
    width: 100%;
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0 10px;
}
li{
    list-style-type: none;
}
ul{
    padding: 0;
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
</style>
