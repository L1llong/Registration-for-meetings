<template>
    <div class="guest-list-container">
        <table class="guest-list">
            <thead>
            <tr>
                <th>№</th>
                <th>ФИО</th>
                <th>Должность</th>
                <th>Заместители</th>
            </tr>
            </thead>
            <tbody class="tbody">
            <GuestListItem v-for="guest in guests" :key="guest.id" :item="guest" @deleteGuest="$emit('deleteGuest', $event)" />
            </tbody>
        </table>
    </div>
</template>

<script>
import GuestListItem from "../item/GuestListItem.vue";

export default {
    components: { GuestListItem },
    props: {
        guests: {
            type: Array,
            required: true
        }
    },
    emits: ['deleteGuest']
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

.guest-list th {
    color: #666;
    text-align: left;
}

.guest-list td {
    border-bottom: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.guest-list tr:last-child td {
    border-bottom: none;
}

.guest-list td, .guest-list td /deep/ td {
    border-bottom: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
</style>
