<template>
    <div class="participants">
        <div
            class="basic-info__header"
            @click="toggleParticipants"
            @click.once="emit('sendBasicInfo');"
        >
            <h2>
                Участники
            </h2>
            <img
                src="/js/assets/img/Vector.svg"
                alt=""
                style="margin-left: 10px"
                :class="{ rotated: isParticipantsVisible }"
            >
        </div>
        <div v-if="isParticipantsVisible">
            <label>
                Количество участников: {{ countParticipants }}
            </label>
            <label>
                Количество групп: {{ countGroup }}
            </label>
            <button @click="addNewGroup">
                Добавить группу
            </button>

            <VueDraggableNext
                :list="groups"
                @change="changePositions"
            >
                <template
                    v-for="(group, index) in groups"
                    :key="index"
                >
                    <div class="item-participants">
                        <div style="display: flex;justify-content: space-between;align-items: center;">
                            <div
                                class="item-participants__group"
                                @click="toggleGroup(index)"
                            >
                                <img
                                    src="/js/assets/img/Vector.svg"
                                    alt=""
                                    :class="{ rotated: isVisibleData[index] }"
                                >
                                <h3 v-if="!isEditingData[index]">
                                    {{ group.name }}
                                </h3>
                                <input v-else
                                       v-model="group.name"
                                       type="text"
                                       style="font-size: 16px; font-weight: bold; margin-left: 20px; width: 500px; height: 30px; padding: 10px;"
                                       @blur="isEditingData[index] = false"
                                >
                            </div>
                            <div class="item-participants__icon">
                                <img
                                    src="/js/assets/img/plus.svg"
                                    alt=""
                                    @click="openModal(index)"
                                >
                                <img
                                    src="/js/assets/img/edit.svg"
                                    alt=""
                                    @click="isEditingData[index] = true"
                                >
                                <img
                                    src="/js/assets/img/delete.svg"
                                    alt=""
                                    @click="deleteGroup(index)"
                                >
                            </div>
                        </div>
                        <div
                            v-if="isVisibleData[index]"
                            class="item-participants__table draggable-container"
                        >
                            <table>
                                <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Имя</th>
                                    <th>Должность</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <VueDraggableNext
                                    :list="group.participants"
                                    :options="{
                                        animation: 150,
                                        scroll: true,
                                        scrollSensitivity: 100,
                                        scrollSpeed: 100,
                                    }"
                                >
                                    <tr
                                        v-for="(participant, id) in group.participants"
                                        :key="participant.id"
                                    >
                                        <td>
                                            <img
                                                src="/js/assets/img/draggable.svg"
                                                alt=""
                                            >
                                        </td>
                                        <td>
                                            {{ allSelectedPersons.findIndex(p => p.id === participant.id) + 1 }}
                                        </td>
                                        <td>
                                            {{ participant.name }}
                                        </td>
                                        <td>
                                            {{ participant.post }}
                                        </td>
                                        <td>
                                            <img
                                                src="/js/assets/img/delete.svg"
                                                alt=""
                                                @click="deleteParticipantFromGroup(id, index, participant.id)"
                                            >
                                        </td>
                                    </tr>
                                </VueDraggableNext>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
            </VueDraggableNext>
        </div>
    </div>

    <ModalComponent
        v-show="hidden"
        :hidden="hidden"
        :persons="persons"
        :selectedGroup="groups[selectedGroupId]"
        :allSelected="allSelectedPersons"
        :selected="selectedPersons"
        @close-modal="hidden = false"
        @add-participant="addParticipant"
        @delete-participant="deleteParticipant"
    />
</template>

<script setup>
import {ref, computed, defineProps, defineEmits} from 'vue';
import {VueDraggableNext} from 'vue-draggable-next'
import ModalComponent from "./ModalComponent.vue";

const props = defineProps({
    data: {
        type: Array,
        default: () => []
    },
    persons: {
        type: Array,
        default: () => []
    },
    isParticipantsVisible: {
        type: Boolean,
        default: false,
    }
});

const enabled = ref(true);
const dragging = ref(false);

const emit = defineEmits(['sendBasicInfo']);

const showGroupBlock = ref(false);
const hidden = ref(false);
const isParticipantsVisible = ref(props.isParticipantsVisible);
const selectedGroupId = ref(0);
const groups = computed(() => props.data);
const selectedPersons = ref([]);
const allSelectedPersons = computed(() => {
    let allPersons = groups.value.map(group => group.participants);
    return [].concat.apply([], allPersons);
});

const isVisibleData = ref(groups.value.map(el => false));
const isEditingData = ref(groups.value.map(el => false));

const countParticipants = computed(() => {
    let count = 0;
    groups.value.forEach((group) => {
        count += group.participants.length;
    });
    return count;
})

const countGroup = computed(() => {
    return groups.value.length;
})

// Открытие модального окна
const openModal = (groupId) => {
    hidden.value = true;
    selectedGroupId.value = groupId;
};

// Удаление участника из группы
const deleteParticipantFromGroup = (participantId, groupId, personId) => {
    groups.value[groupId].participants.splice(participantId, 1);
    selectedPersons.value.splice(selectedPersons.value.findIndex((p) => p.id === personId), 1);
}

const deleteParticipant = (participant) => {
    for (let group of groups.value) {
        let index = group.participants.findIndex(p => p.id === participant.id);
        if (index !== -1) {
            group.participants.splice(index, 1);
            return;
        }
    }
}

const addParticipant = (participant) => {
    groups.value[selectedGroupId.value].participants.push(participant);
}

// Добавление участников в группу
const addParticipants = (participants) => {

    let position = 1;
    participants.forEach(participant => {
        participant.position = position;
        position++;
    })

    const selectedGroup = groups.value[selectedGroupId.value];
    participants.forEach((participant) => {
        const existingParticipant = groups.value.find((group) => {
            return group.participants.some((tableParticipant) => tableParticipant.id === participant.id);
        });
        if (!existingParticipant) {
            selectedGroup.participants.push(participant);
            if (selectedPersons.value.findIndex(p => p.id === participant.id) === -1) {
                selectedPersons.value.push(participant);
            }
        }
    });
};

// Переключение видимости участников
const toggleParticipants = () => {
    isParticipantsVisible.value = !isParticipantsVisible.value;
};

// Добавление новой группы
const addNewGroup = () => {
    showGroupBlock.value = true;
    const newGroup = {
        name: `Группа ${groups.value.length + 1}`,
        participants: [],
        position: groups.value.length + 1,
        group_id: 0,
    };
    groups.value.push(newGroup);
    isVisibleData.value.push(false);
    isEditingData.value.push(false);
    countGroup.value++;
};

// Удаление группы
const deleteGroup = (index) => {
    for (let participant in groups.value[index].participants) {
        selectedPersons.value.splice(selectedPersons.value.findIndex((p) => p.id === participant.id), 1);
    }
    groups.value.splice(index, 1);
    countGroup.value--;
};

// Переключение видимости групп
const toggleGroup = (index) => {
    if (!isEditingData.value[index]) {
        isVisibleData.value[index] = !isVisibleData.value[index];
    }
};

const changePositions = () => {
    groups.value.forEach((group, index) => {
        group.position = index + 1;
    })
}

</script>

<style lang="scss">
@import "../../assets/styles/scss/mixins.scss";

.participants {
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

.item-participants {
    background: #EFEBF4;
    font-size: 16px;
    border-radius: 10px;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px 0 5px;
    margin: 10px 0 30px 0;
    width: 90%;

    h3 {
        margin-left: 20px;
    }
}

.item-participants__group {
    display: flex;
    cursor: pointer;
}

.item-participants__icon {
    display: flex;
    gap: 30px;
}

.item-participants__table {
    width: 100%;
    margin-top: 40px;
    padding-right: 20px;
    th:last-child, td:last-child {
        text-align: right;
    }

    tbody tr {
        grid-template-columns: 5% 5% 40% 45% 5%;
    }
}

table {
    @include table-style;

    thead tr {
        grid-template-columns: 5% 45% 45% 5%;
    }

    tbody tr {
        grid-template-columns: 5% 45% 45% 5%;
    }
}

.draggable-container {
    overflow-y: auto;
    max-height: 500px;
}

</style>
