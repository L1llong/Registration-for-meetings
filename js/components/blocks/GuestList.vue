<template>
    <div class="guest__container">
        <div v-for="guest in guests" :key="guest.id" class="guest-list">
            <GuestListItem :item="guest"/>
        </div>
    </div>
</template>

<script>
import GuestListItem from "../item/GuestListItem.vue";
import { defineComponent } from "vue";

export default defineComponent({
    components: { GuestListItem },
    setup() {
        const guests = [
            {id:1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance:[
                    {id:1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id:2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id:3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]},
            {id:1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance:[
                    {id:1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id:2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id:3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]},
            {id:1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания',
                assintance:[
                    {id:1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id:2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id:3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]}
            // Добавьте других гостей по аналогии
        ];

        return {
            guests
        };
    }
});
</script>

<style lang="scss">

</style>
