<template>
    <div class="main__content--participants">
        <div class="main__content--basicHeader" @click="toggleParticipants" style="cursor: pointer">
            <h2>Участники</h2>
            <img :class="{ rotated: isParticipantsVisible }" src="/js/assets/img/Vector.svg" alt="" style="margin-left: 10px">
        </div>

        <div v-if="isParticipantsVisible">
            <label>Количество участников: 142</label>
            <label>Количество групп: {{ countGroup }}</label>
            <button @click="addNewGroup">Добавить</button>
            <template v-for="(group, index) in groups" :key="index" v-if="showGroupBlock">
                <div class="main__content--item">
                    <div style="display: flex;justify-content: space-between;align-items: center;">
                        <div class="group" @click="toggleGroup(index)">
                            <img :class="{ rotated: group.isVisible }" src="/js/assets/img/Vector.svg" alt="">
                            <h3 v-if="!group.isEditing">{{ group.name }}</h3>
                            <input v-else type="text" v-model="group.name" @blur="group.isEditing = false" style="font-size: 16px; font-weight: bold; margin-left: 20px; width: 500px; height: 30px; padding: 10px;">
                        </div>
                        <div class="icon">
                            <img src="/js/assets/img/plus.svg" alt="" @click="hidden=!hidden">
                            <img src="/js/assets/img/edit.svg" alt="" @click="group.isEditing = true">
                            <img src="/js/assets/img/delete.svg" alt="" @click="deleteGroup(index)">
                        </div>
                    </div>
                    <div v-if="group.isVisible" class="templates-container__list">
                        <table>
                            <thead>
                            <tr>
                                <th>№</th>
                                <th>Имя</th>
                                <th>Должность</th>
                                <th><input type="checkbox" @change="selectAllCheckboxes" ref="selectAllCheckbox"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="template in tables" :key="template.id">
                                <td>{{ template.id }}</td>
                                <td>{{ template.name }}</td>
                                <td>{{ template.post }}</td>
                                <td>
                                    <input type="checkbox" name="" id="">
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </div>
    </div>
    <ModalComponent v-show="hidden" :hidden="hidden" @close-modal="hidden = false" @add-participants="addParticipants" />
</template>

<script setup>
import { ref } from 'vue';
import ModalComponent from "./ModalComponent.vue";

const countGroup = ref(0);
const showGroupBlock = ref(false);
const groups = ref([]);
const hidden = ref(false);
const isParticipantsVisible = ref(true)

const toggleParticipants = () => {
    isParticipantsVisible.value = !isParticipantsVisible.value;
};

const addNewGroup = () => {
    showGroupBlock.value = true;
    groups.value.push({ name: `Группа ${groups.value.length + 1}` });
    countGroup.value++;
};

const deleteGroup = (index) => {
    groups.value.splice(index, 1);
    countGroup.value--;
};

const toggleGroup = (index) => {
    if (!groups.value[index].isEditing) {
        groups.value[index].isVisible = !groups.value[index].isVisible;
    }
};

const tables = ref([]);

const selectAllCheckboxes = (e) => {
    const checkboxes = document.querySelectorAll('tbody tr td:last-child input[type="checkbox"]');
    checkboxes.forEach((checkbox) => {
        checkbox.checked = e.target.checked;
    });
};

const addParticipants = (participants) => {
    tables.value.push(...participants);
    selectedParticipants.value = participants;
    hidden.value = false;
};
const closeModal = () => {
    hidden.value = false;
}
</script>

<style lang="scss">
.main__content--participants {
    padding-left: 20px;

    label {
        margin-left: 20px;
    }

    button {
        margin-left: 20px;
    }

    label:first-child {
        margin-left: 0;
    }
}

.main__content--item {
    background: #EFEBF4;
    font-size: 16px;
    border-radius: 10px;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px 0 5px;
    margin: 10px 0 20px 0;

    h3 {
        margin-left: 20px;
    }
}

.group {
    display: flex;
    cursor: pointer;
}

.icon {
    display: flex;
    gap: 30px;
}

.templates-container__list {
    width:100%;
    margin-top: 40px;

    th:last-child, td:last-child {
        text-align: right;
    }
}

table {
    width: 100%;

    thead tr {
        color: #CFCED4;
        display: grid;
        grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
        margin-bottom: 20px;
    }

    tbody tr {
        text-align: center;
        display: grid;
        grid-template-columns: 25% 20% 15% 15% 13% 6% 6%;
        padding-bottom: 20px;
        padding-top: 20px;
        border-top: #CFCED4 solid 1px;
        transition: 0.3s;
        cursor: pointer;

        img {
            height: 24px;
            width: 21px;
            cursor: pointer;
        }
    }

    tbody tr:hover {
        background-color: #EFEBF4;
    }

    th, td {
        text-align: left;
    }
}
</style>
