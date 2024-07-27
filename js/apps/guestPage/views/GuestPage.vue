<template>
    <MainLayout :username="username" :isAdmin="isAdmin">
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
                @refactor-guest="editGuest($event)"
            />
            <NewGuestModal
                :hidden="isHidden"
                :newGuest="newGuestData"
                :checkbox-on="isCheckboxOn"
                :guests="guest_list"
                @create-guest="createGuest"
                @toggle-hidden="isHidden = !isHidden"
                @toggle-checkbox="isCheckboxOn = !isCheckboxOn"
            />
            <RefactorGuestModal
                :hidden="editHidden"
                :guest="guestData"
                @toggle-hidden="editHidden = !editHidden"
                @update-guest="updateGuest"
            />
        </div>
    </MainLayout>
</template>

<script setup>
import {computed, ref} from "vue";
import GuestList from "../../../components/blocks/GuestList.vue";
import NewGuestModal from "../../../components/forms/NewGuestModal.vue";
import GuestLayout from "../../../components/blocks/GuestLayout.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import GuestsApi from "../../../shared/api/guestsApi";
import RefactorGuestModal from "../../../components/blocks/RefactorGuestModal.vue";

const props = defineProps({
    guest_list: {
        type: Array,
        default: () => []
    },
    username: String,
    isAdmin: Boolean,
});

const isHidden = ref(false);
const editHidden = ref(false);
const isCheckboxOn = ref(false);
const searchQuery = ref('');
const newGuestData = ref({
    fullName: '',
    position: '',
    assistance: []
});
const guestData = ref({});

const editGuest = async (id) => {
    try {
        const guest = await getInfoAboutGuestAjax(id);
        if (guest.assistance && guest.assistance.length > 0) {
            guest.assistance = guest.assistance.map(a => ({
                ...a,
                isdeleted: a.isdeleted !== undefined ? a.isdeleted : false
            }));
        }
        guestData.value = guest;
        console.log(guestData.value);
        editHidden.value = true;
    } catch (error) {
        console.error('Ошибка при получении данных о госте:', error);
    }
};

const deleteGuest = (id) => {
    const index = props.guest_list.findIndex(item => item.id === id);
    if (index !== -1) {
        props.guest_list.splice(index, 1);
    }
};

const createGuest = () => {
    if (newGuestData.value.fullName && newGuestData.value.position) {
        const newGuestDataObject = {
            id: props.guest_list.length + 1,
            fullname: newGuestData.value.fullName,
            post: newGuestData.value.position,
            assistance: newGuestData.value.assistance.map(assistant => ({
                id: 0,
                fullname: assistant.fullname,
                post: assistant.post
            }))
        };

        createGuestAjax(newGuestDataObject);

        props.guest_list.push(newGuestDataObject);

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
        return response.data[0];
    } catch (error) {
        console.error('Ошибка при получении данных о госте:', error);
        throw error;
    }
};

const updateGuest = async (updatedGuest) => {
    console.log('Полученные данные для обновления:', updatedGuest);
    try {
        await GuestsApi.refactorGuest(updatedGuest.id, updatedGuest);
        const index = props.guest_list.findIndex(item => item.id === updatedGuest.id);
        if (index !== -1) {
            props.guest_list[index] = updatedGuest;
        }
        editHidden.value = false;
        window.location.reload();
    } catch (error) {
        console.error('Ошибка при обновлении данных о госте:', error);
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
