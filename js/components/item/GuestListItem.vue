<template>
    <div class="list__item">
        <div class="list__item-checkbox">
            <input type="checkbox">
        </div>
        <div class="list__item-id">
            {{ item.id }}
        </div>
        <div class="list__item-fullname">
            {{ item.fullName }}
        </div>
        <div class="list__item-position">
            {{ item.position }}
        </div>
        <div class="list__item-assintance">
            <div v-for="assintance in item.assintance" :key="assintance.id" class="list__item-assintance">
                {{ assintance.fullName }}
                {{ assintance.position }}
            </div>
        </div>

        <div class="list__item-btn">
            ...
        </div>
    </div>
</template>

<script>


export default {
    data() {
        return {
            id: this.item.id,
            fullName: this.item.fullName,
            position: this.item.position,
            assintance: this.item.assintance
        }
    },
    props: {
        item: {
            type: Object,
            required: true
        }
    }
}
</script>

<style lang="scss">
.list__item {
    display: flex;
    justify-content: space-around;
    align-items: center;
}
</style>
