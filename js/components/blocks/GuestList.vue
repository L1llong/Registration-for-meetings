<template>
    <div class="guest-list">
        <table class="guest-list__table">
            <thead>
                <tr>
                    <th
                        v-for="header in headers"
                    >
                        {{ header }}
                    </th>
                </tr>
            </thead>
            <tbody class="guest-list__table-body">
                <GuestListItem
                    v-for="guest in guests"
                    :key="guest.id"
                    :item="guest"
                    @deleteGuest="$emit('deleteGuest', $event)"
                />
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
const headers= ["№", "ФИО", "Должность", "Заместители"];

const emit = defineEmits(['deleteGuest']);
</script>

<style lang="scss">
.guest-list {
    width: 100%;
}

.guest-list__table {
    width: 100%;
    border-collapse: collapse;
    tbody tr{
        border-top: #CFCED4 solid 1px;
    }
    tbody tr:hover {
        background-color: #EFEBF4;

    }

}

.guest-list__table th {
    color: #666;
    text-align: left;
}

.guest-list__table-body {
    color: black;
    font-size: 16px;
    font-weight: 600;
}
</style>

