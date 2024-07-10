<template>
<div class="list__item">
    <div class="list__item-id">
        {{item.id}}
    </div>
    <div class="list__item-fullname">
        {{item.fullName}}
    </div>
    <div class="list__item-position">
        {{item.position}}
    </div>
    <div v-for="assintance in item.assintance" :key="assintance.id" class="list__item-assintance">

    </div>
    <div class="list__item-btn">

    </div>
</div>
</template>

<script>
import { defineProps } from 'vue';

export default {
    setup(props) {
        const {item, prop2} = defineProps({
            item: {
                type: Object,
                default:{id:1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                    assintance:[
                        {id:1, fullName: 'Петрова Анна Сергеевна', position: 'Управляющая компания'},
                        {id:2, fullName: 'Петров Алексей Иванович', position: 'Управляющая компания'},
                        {id:3, fullName: 'Иванова Регина Алексеевна', position: 'Управляющая компания'},
                    ]}
            },
            prop2: {
                type: Number,
                default: 0
            }
        });

        // Дополнительная логика компонента

        return {
            item,
            prop2
        };
    }
}
</script>

<style lang="scss">

</style>
