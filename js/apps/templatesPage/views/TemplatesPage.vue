<template>
    <MainLayout :username="username" :isAdmin="isAdmin">
        <ConfirmModal
            v-show="confirmModalIsOpen"
            @cancel="confirmModalIsOpen = false"
            @confirm="deleteTemplate"
        />
        <div class="templates-container">
            <h1>Список шаблонов</h1>
            <div class="templates-container__row-container">
                <input
                    class="templates-container__search"
                    type="text"
                    placeholder="Найти по названию"
                    v-model="search"
                >
                <a href="/new_meeting">
                    <button class="templates-container__create-button">
                        Создать новый шаблон
                    </button>
                </a>

            </div>
            <div class="templates-container__list">
                <MeetingTable
                    :meetings="templates"
                    :search="search"
                    @delete="onDelete"
                    @open="onOpen"
                />
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { defineProps, ref } from 'vue';
import MainLayout from "../../../components/blocks/MainLayout.vue";
import MeetingTable from "../../../components/blocks/MeetingTable.vue";
import ConfirmModal from "../../../components/blocks/ConfirmModal.vue";
import MeetingsApi from "../../../shared/api/meetingsApi";

const props = defineProps({
    username: String,
    templates: {
        type: Array,
        default: () => [],
    },
    isAdmin: Boolean,
});
const search = ref('');
const templates = ref([...props.templates]);
let templateToBeDeleted = ref();
let confirmModalIsOpen = ref(false);

const onDelete = (id) => {
    confirmModalIsOpen.value = true;
    templateToBeDeleted.value = id;
}

const deleteTemplateAjax = () => {
    MeetingsApi.deleteMeeting(templateToBeDeleted.value)
        .catch(error => {
            alert("Извините! Ошибка удаления шаблона");
        });
}

const deleteTemplate = () => {
    const index = templates.value.findIndex((item) => item.id === templateToBeDeleted.value);
    confirmModalIsOpen.value = false;
    if (index !== -1) {
        templates.value.splice(index, 1);
        deleteTemplateAjax();
    }
}
const onOpen = (id) => {
    const url = '/main_page/meeting_' + id;
    window.open(url, '_blank');
    window.location.reload()
}
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/scss/reset";

.templates-container {
    width: 100%;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;

    & h1 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
    }

    & .templates-container__search {
        width: 70%;
        height: 40px;
        border-radius: 5px;
        padding: 4px 16px;
        font-weight: normal;
        border: #888888 1px solid;

        &::placeholder {
            font-size: 16px;
            margin-left: 24px;
        }
    }
}

.templates-container__create-button {
    background-color: #EFEBF4;
    color: #3A0078;
    border-radius: 10px;
    border: none;
    padding: 15px 20px;

    a {
        text-decoration: none;
    }
}

.templates-container__row-container {
    display: flex;
    flex-direction: row;
    width: 100%;
    justify-content: space-around;
    align-items: center;
}

.templates-container__list {
    width: 100%;
    margin-top: 40px;
}
</style>
