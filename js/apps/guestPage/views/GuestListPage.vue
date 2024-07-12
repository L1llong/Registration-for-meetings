<template>
    <MainLayout>
        <div class="guest__page">
            <GuestLayout
                :searchQuery="searchQuery" :isHidden="isHidden"
                @updateSearchQuery="searchQuery = $event" @toggleHidden="isHidden = !isHidden" />
            <GuestList v-if="filteredGuests.length > 0" :guests="filteredGuests" @deleteGuest="deleteGuest"/>
            <div v-else class="list__else"><h2>Похоже, таких гостей нет</h2></div>
            <ModalGuestList :hidden="isHidden" :newGuest="newGuestData" :assistance="assistanceData"
                            :checkboxOn="isCheckboxOn" :guests="guestsData" @createGuest="createGuest"
                            @toggleHidden="isHidden = !isHidden"  @toggleCheckbox="isCheckboxOn = !isCheckboxOn"/>
        </div>
    </MainLayout>
</template>

<script>
import { defineComponent, computed, ref } from "vue";
import GuestList from "../../../components/blocks/GuestList.vue";
import ModalGuestList from "../../../components/blocks/ModalGuestList.vue";
import GuestLayout from "../../../components/blocks/GuestLayout.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";

export default defineComponent({
    components: { GuestList, ModalGuestList, GuestLayout,MainLayout },
    setup() {
        const isHidden = ref(false);
        const isCheckboxOn = ref(false);
        const searchQuery = ref('');
        const newGuestData = ref({
            fullName: '',
            position: '',
            assistance: []
        });
        const assistanceData = ref({
            fullName: '',
            position: '',
        });
        const guestsData = ref([
            {
                id: 1, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 2, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 3, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 4, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 5, fullName: 'Иванов Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            },
            {
                id: 6, fullName: 'Хитрый Иван Алексеевич', position: 'Управляющая компания', assistance: [
                    {id: 1, fullName: 'Петрова Анна Сергеевна', position: '1-й зам'},
                    {id: 2, fullName: 'Петров Алексей Иванович', position: '2-й зам'},
                    {id: 3, fullName: 'Иванова Регина Алексеевна', position: '3-й зам'},
                ]
            }
        ]);

        const deleteGuest = (id) => {
            const index = guestsData.value.findIndex(item => item.id === id);
            console.log(guestsData.value.length)
            console.log(index)
            if (index !== -1) {
                guestsData.value.splice(index, 1);
            }
        };

        const filteredGuests = computed(() => {
            if (searchQuery.value === '') {
                return guestsData.value;
            } else {
                return guestsData.value.filter(item => item.fullName.toLowerCase().includes(searchQuery.value.toLowerCase()));
            }
        });

        const createGuest = () => {
            if (newGuestData.value.fullName && newGuestData.value.position) {
                const newGuestDataObject = {
                    id: guestsData.value.length + 1,
                    fullName: newGuestData.value.fullName,
                    position: newGuestData.value.position,
                    assistance: newGuestData.value.assistance
                };
                guestsData.value.push(newGuestDataObject);
                newGuestData.value.fullName = '';
                newGuestData.value.position = '';
                newGuestData.value.assistance = [];
                isHidden.value = false;
            }
        };

        return {
            guestsData,
            searchQuery,
            filteredGuests,
            isHidden,
            newGuestData,
            isCheckboxOn,
            assistanceData,
            createGuest,
            deleteGuest
        };
    }
});
</script>

<style lang="scss">
.guest__page {
    font-size: 16px;
    & h2 {
        text-align: center;
        margin: 20px 0;
        font-style: italic;
    }
}
</style>
