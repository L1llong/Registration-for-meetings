<template>
    <tr class="guest__list-row">
        <td>{{ item.id }}</td>
        <td>{{ item.fullName }}</td>
        <td>{{ item.position }}</td>
        <td>
            <div v-for="assintance in item.assintance" :key="assintance.id" class="assistance-list">
                {{ assintance.fullName }} - {{ assintance.position }}
            </div>
        </td>
        <td>
            <!--@click= $emit('delete',item.id)-->
            <img :src="deleteImg" alt="Троеточие" class="row__img">
        </td>
    </tr>
</template>

<script>
import { ref, computed } from 'vue'

export default {
    props: {
        item: {
            type: Object,
            required: true
        }
    },
    setup(props) {
        const item = props.item

        const deleteImg = computed(() => '/js/assets/img/delete.png')

        return {
            item,
            deleteImg
        }
    }
}
</script>

<style lang="scss">
.list__item-assintance {
    font-size: 12px;
}
.row__img{
    width:20px ;
    height:20px;
    transition:0.2s;
    &:hover{
        width:24px;
        height: 24px;

    }
}
.assistance-list{
    margin-bottom: 5px;
}

</style>
