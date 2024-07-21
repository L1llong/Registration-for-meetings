<template>
    <div class="guest__page">
        <div class="guest__container">
            <div class="guest__container-layout">
                <h1>Список гостей</h1>
                <div class="input__btn-container">
                    <div class="container__search">
                        <input v-model="searchQuery" class="container__search-input" type="text" placeholder="Найти по ФИО">
                        <img src="/js/assets/img/search.png" alt="">
                    </div>
                    <div class="guest__btn">
                        <button @click="isHidden = !isHidden">Добавить нового гостя</button>
                    </div>
                </div>

            </div>
            <GuestList v-if="filteredGuests.length > 0" :guests="filteredGuests" />
            <div v-else class="list__else">
                <h2>Похоже, таких гостей нет</h2>
            </div>
        </div>
        <ModalGuestList :hidden="isHidden" :newGuest="newGuestData"
                        :assistance="assistanceData" :checkboxOn="isCheckboxOn"
                        :guests="guestsData"
                        @toggleHidden="isHidden = !isHidden" @createGuest="createGuest"
                        @toggleCheckbox="isCheckboxOn = !isCheckboxOn"/>
    </div>
</template>

<script>
import { defineComponent, computed, ref } from "vue";
import GuestList from "./GuestList.vue";
import ModalGuestList from "./ModalGuestList.vue";

export default defineComponent({
    components: { GuestList, ModalGuestList },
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
            createGuest
        };
    }
});
</script>

<style lang="scss">
.guest__page {
    font-size: 16px;
}

.guest__container {
    h1 {
        text-align: center;
        margin: 20px 0;
    }

    h2 {
        text-align: center;
        margin: 20px 0;
        font-style: italic;
    }
}

.container__search {
    width: 60%;
    height: 50px;
    border-radius: 5px;
    position: relative;

    &-input {
        width: 100%;
        border-radius: 5px;
        height: 100%;
        margin: 0 auto;
        padding: 10px 5px 0 5px;
        border-color: #CFCED4;
    }

    img {
        position: absolute;
        top: 60%;
        transform: translateY(-60%);
        right: 0;
    }
}

.guest__btn {
    & button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        background-color: #EFEBF4;
        color: #3A0078;
    }
}

.input__btn-container {
    width: 80%;
    margin: 0 auto;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: space-around;
}
</style>
