<template>
    <MainLayout>
        <div class="guest-page">
            <GuestLayout
                :search-query="searchQuery"
                :is-hidden="isHidden"
                @update-search-query="searchQuery = $event"
                @toggle-hidden="isHidden = !isHidden"
            />
            <GuestList
                :guests="filteredGuests"
                @delete-guest="deleteGuest"
                @refactor-guest="getInfoAboutGuestAjax($event)"
            />
            <ModalGuestList
                :hidden="isHidden"
                :newGuest="newGuestData"
                :assistance="assistanceData"
                :checkbox-on="isCheckboxOn"
                :guests="guest_list"
                @create-guest="createGuest"
                @toggle-hidden="isHidden = !isHidden"
                @toggle-checkbox="isCheckboxOn = !isCheckboxOn"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import {computed, ref} from "vue";
import GuestList from "../../../components/blocks/GuestList.vue";
import ModalGuestList from "../../../components/blocks/ModalGuestList.vue";
import GuestLayout from "../../../components/blocks/GuestLayout.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import GuestsApi from "../../../shared/api/guestsApi";

const props = defineProps({
    guest_list: {
        type: Array,
        default: () => []
    }
});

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


const deleteGuest = (id) => {
    const index = props.guest_list.findIndex(item => item.id === id);
    if (index !== -1) {
        props.guest_list.splice(index, 1);
    }
};

const createGuest = () => {
    if (newGuestData.value.fullName && newGuestData.value.position) {
        const newGuestDataObject = {
            id: 0,
            fullname: newGuestData.value.fullName,
            post: newGuestData.value.position,
            assistance: newGuestData.value.assistance.map(assistant => ({
                id: 0,
                fullname: assistant.fullname,
                post: assistant.post
            }))
        };
        createGuestAjax(newGuestDataObject);
        newGuestData.value.fullName = '';
        newGuestData.value.position = '';
        newGuestData.value.assistance = [];
        isHidden.value = false;
    }
};

const createGuestAjax = (newGuest) => {
    GuestsApi.createGuest(newGuest)
        .catch(error => {
            alert("Извините! Ошибка создания" + error);
        });
};

const getInfoAboutGuestAjax = async (id) => {
    try {
        const response = await GuestsApi.getRefactorGuest(id);
        console.log('Данные:', response);
        return response;
    } catch (error) {
        console.error('Ошибка при получении данных о госте:', error);
        throw error;
    }
};

const filteredGuests = computed(() => {
    if (searchQuery.value === '') {
        return props.guest_list.sort((a, b) => a.id - b.id);
    }
    return props.guest_list.filter(item =>
        item.fullname.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        item.post.toLowerCase().includes(searchQuery.value.toLowerCase())
    );
});
</script>

<style scoped lang="scss">
.guest-page {
    font-size: 16px;
}

</style>
