<template>
    <div class="modal">
        <div class="modal__container">
            <div class="modal__content">
                <div style="display: flex; justify-content: space-between">
                    <h2>
                        Добавление участников
                    </h2>
                    <img
                        src="/js/assets/img/cancel.svg"
                        alt=""
                        @click="$emit('close-modal')"
                    >
                </div>
                <input
                    class="search"
                    type="search"
                    v-model="searchQuery"
                    placeholder="Найти по имени"
                >
                <table>
                    <thead>
                    <tr>
                        <th>
                            <input
                                type="checkbox"
                                @click="selectAllCheckboxes"
                            >
                        </th>
                        <th>
                            Имя
                        </th>
                        <th>
                            Должность
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr
                        v-for="participant in filteredParticipants"
                        :key="participant.id"
                        @click="toggleParticipantSelection(participant)"
                    >
                        <td>
                            <div
                                v-if="participant.isSelected"
                                class="custom-checkbox"
                            >
                                {{ selectionOrder.indexOf(participant.id) + 1 }}
                            </div>
                            <input
                                v-else
                                type="checkbox"
                                v-model="participant.isSelected"
                            >
                        </td>
                        <td>
                            {{ participant.name }}
                        </td>
                        <td>
                            {{ participant.post }}
                        </td>
                    </tr>
                    </tbody>
                </table>
                <div class="modal__footer">
                    <span>
                        Выбрано участников: {{ selectedParticipants.length }}
                    </span>
                    <button
                        @click="$emit('add-participants', selectedParticipants);
                        $emit('close-modal')">Добавить
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, computed} from 'vue';
import {defineProps} from 'vue';

defineProps({
    hidden: Boolean,
    groupId: Number
});


const searchQuery = ref('');
const selectedParticipants = ref([]);
const participants = ref([
    {id: 1, name: 'Иван Иванов', post: 'Руководитель', isSelected: false},
    {id: 2, name: 'Петр Петров', post: 'Инженер', isSelected: false},
    {id: 3, name: 'Сидор Сидоров', post: 'Маркетолог', isSelected: false},
    {id: 4, name: 'Алексей Алексеев', post: 'Программист', isSelected: false},
    {id: 5, name: 'Антон Антонов', post: 'Менеджер', isSelected: false},
    {id: 6, name: 'Андрей Андрёев', post: 'Руководитель', isSelected: false},
    {id: 7, name: 'Алексей Алексеев', post: 'Программист', isSelected: false},
    {id: 8, name: 'Антон Антонов', post: 'Менеджер', isSelected: false},
    {id: 9, name: 'Алексей Алексеев', post: 'Руководитель', isSelected: false},
    {id: 10, name: 'Антон Антонов', post: 'Менеджер', isSelected: false},
    {id: 11, name: 'Алексей Алексеев', post: 'Программист', isSelected: false},
]);

// обработчик для события update-participants

// Поиск по имени
const filteredParticipants = computed(() => {
    return participants.value.filter(participant => {
        return participant.name.toLowerCase().includes(searchQuery.value.toLowerCase());
    });
});


// Выбор участника
const selectionOrder = ref([]);
const toggleParticipantSelection = (participant) => {
    participant.isSelected = !participant.isSelected;
    if (participant.isSelected) {
        if (!selectedParticipants.value.some((p) => p.id === participant.id)) {
            selectedParticipants.value.push(participant);
            selectionOrder.value.push(participant.id);
        }
    } else {
        const index = selectedParticipants.value.findIndex((p) => p.id === participant.id);
        if (index !== -1) {
            selectedParticipants.value.splice(index, 1);
            selectionOrder.value.splice(selectionOrder.value.indexOf(participant.id), 1);
        }
    }
};

// Выбор всех чекбоксов
const selectAllCheckboxes = (e) => {
    participants.value.forEach((participant) => {
        participant.isSelected = e.target.checked;
        if (e.target.checked) {
            if (!selectedParticipants.value.some((p) => p.id === participant.id)) {
                selectedParticipants.value.push(participant);
            }
        } else {
            const index = selectedParticipants.value.findIndex((p) => p.id === participant.id);
            if (index !== -1) {
                selectedParticipants.value.splice(index, 1);
            }
        }
    });
};
</script>

<style scoped>
@import "../../assets/styles/scss/_mixins.scss";

.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal__container {
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 20px;
    padding: 20px;
    width: 720px;
    height: 700px;
    position: relative;

}

.modal__content {
    padding: 20px;
    overflow-y: auto;
    max-height: 650px;
    box-sizing: border-box;

    .search {
        margin-bottom: 20px;
        width: 95%;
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

.modal__footer {
    position: absolute;
    bottom: 0;
    border-top: solid 1px #dddddd;
    width: 90%;
    display: flex;
    justify-content: flex-end;
    align-items: center;

    button {
        margin: 10px 20px;
    }
}

table {
    @include table-style;

    thead tr {
        grid-template-columns: 10% 45% 45%;
    }

    tbody tr {
        grid-template-columns: 10% 45% 45%;
    }
}

.custom-checkbox {
    display: inline-block;
    width: 20px;
    height: 20px;
    line-height: 20px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #9A41FE;
    color: white;
    font-size: 14px;
}
</style>
