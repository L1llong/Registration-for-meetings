<template>
    <div class="guest-list" >
        <table  v-if="guests.length>0" class="guest-list__table">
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
                    @refactor-guest="$emit('refactorGuest', $event)"
                />
            </tbody>
        </table>
        <div v-else class="guest-page__empty">
            <h2 class="empty-info">
                Похоже, таких гостей нет
            </h2>
        </div>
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

const emit = defineEmits(['deleteGuest','refactorGuest']);
</script>

<style lang="scss">
.guest-list {
    width: 100%;
}

.guest-list__table {
    width: 100%;
    border-collapse: collapse;
    thead tr{
        display: grid;
        align-items: center;
        grid-template-columns: 5% 16% 44% 30% 5%;
    }
    tbody tr{
        border-top: #CFCED4 solid 1px;
        display: grid;
        align-items: center;
        grid-template-columns: 5% 16% 44% 30% 5%;
        padding: 20px 0;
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
.guest-page__empty {
    text-align: center;
    margin: 20px 0;
    font-style: italic;
}
</style>

