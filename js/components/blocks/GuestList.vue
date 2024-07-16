<template>
    <div class="guest-list">
        <table class="guest-list__table">
            <thead>
            <tr>
                <th>№</th>
                <th>ФИО</th>
                <th>Должность</th>
                <th>Заместители</th>
            </tr>
            </thead>
            <tbody class="guest-list__table-body">
            <GuestListItem
                v-for="guest in guests"
                :key="guest.id"
                :item="guest"
                @deleteGuest="$emit('deleteGuest', $event)"/>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import GuestListItem from "../item/GuestListItem.vue";

const props = defineProps({
    guests: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['deleteGuest']);
</script>

<style lang="scss">
.guest-list__table-body {
    color: black;
    font-size: 16px;
    font-weight: 600;
}

.guest-list {
    width: 80%;
    margin: 0 auto;
}

.guest-list__table {
    width: 100%;
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0 10px;
}

.guest-list__table th {
    color: #666;
    text-align: left;
}

/* Используем deep селектор для применения стилей к дочерним компонентам */

</style>
