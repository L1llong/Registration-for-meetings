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
            <img @click="toggleAssistants" :src="ellipsImg" alt="Троеточие" class="row__img">
        </td>
    </tr>
</template>

<script>
export default {
    data() {
        return {
            showAssistants: false
        };
    },
    props: {
        item: {
            type: Object,
            required: true
        }
    },
    computed: {
        arrowImg() {
            return '/js/assets/img/Vector.svg'
        },
        ellipsImg() {
            return '/js/assets/img/ellips.png';
        }
    },
    methods: {
        toggleAssistants() {
            this.showAssistants = !this.showAssistants;
        }
    }
};
</script>

<style lang="scss">
.list__item-assintance {
    font-size: 12px;
}
.row__img{
    width:32px ;
    height: 32px;
}
.assistance-list{
    margin-bottom: 5px;
}
.guest__list-row:hover{
    background-color: silver;
    border-radius: 5px;
}
</style>
