<template>
    <tr
        class="guest-list-item"
        :id="item.id"
    >
        <td class="guest-list-item__cell list-item__id">
            {{ item.id }}
        </td>
        <td class="guest-list-item__cell">
            {{ item.fullname }}
        </td>
        <td class="guest-list-item__cell">
            {{ item.post }}
        </td>
        <td class="guest-list-item__assistance assistance">
            <ul
                v-if="item.assistance.length>0"
                class="assistance__ul"
            >
                <li
                    v-for="assistant in item.assistance"
                    :key="assistant.id"
                    class="assistance__ul-item"
                >
                    <a :href="`#${assistant.id}`">
                        {{ assistant.fullname }} - {{ assistant.post }}
                    </a>
                </li>
            </ul>
            <div
                v-else
                class="assistance__none"
            >
                Пока нет заместителей
            </div>
        </td>
        <td class="guest-list-item__cell refactor-icon" >
            <img
                src="/js/assets/img/refactor.png"
                class="action-icon"
                alt=""
                @click="$emit('refactorGuest', item.id)"
            >
        </td>


<!--        <td class="guest-list-item__cell">
            <img
                src="/js/assets/img/delete.png"
                alt=""
                @click="$emit('deleteGuest', item.id)"
            >
        </td>-->
    </tr>
</template>

<script setup>
const props = defineProps({
    item: {
        type: Object,
        required: true
    }
});
const emit = defineEmits(['deleteGuest','refactorGuest']);
</script>

<style lang="scss">
.guest-list-item__cell {
    padding: 10px 0;
    text-align: left;
}

.refactor-icon{
    display: flex;
    justify-content: flex-end;
    align-items: center;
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
            a{
                text-decoration: none;
                color: black;
            }
            a:hover{
                color: blue;
            }
        }
    }
}

.action-icon {
    margin-right: 10px;
    cursor: pointer;
}

.list-item__id{
    width: 5%;
}

.guest-list-item:hover{
    border-top: #EFEBF4 solid 1px;
}
.assistance__none{}
</style>
