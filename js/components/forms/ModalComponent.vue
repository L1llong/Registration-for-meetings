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
                    v-model="searchQuery"
                    type="search"
                    placeholder="Найти по имени"
                    class="search"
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
                                v-if="props.allSelected.findIndex(p => p.id === participant.id || p.person_id === participant.id) !== -1"
                                class="custom-checkbox"
                            >
                                {{
                                    props.allSelected.findIndex(p => p.id === participant.id || p.person_id === participant.id) + 1
                                }}
                            </div>
                            <input
                                v-else
                                type="checkbox"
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
                        Выбрано участников: {{ props.allSelected.length }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, computed, defineProps, defineEmits} from 'vue';

const props = defineProps({
    hidden: Boolean,
    persons: Array,
    selected: {
        type: Array,
        default: () => [],
    },
    allSelected: {
        type: Array,
        default: () => [],
    },
    selectedGroup: {
        type: Object,
        default: () => {
        },
    },
});

const emit = defineEmits(['addParticipant', 'deleteParticipant']);

const searchQuery = ref('');
const participants = computed(() => props.persons);

// Поиск по имени
const filteredParticipants = computed(() => {
    return participants.value.filter(participant => {
        return participant.name.toLowerCase().includes(searchQuery.value.toLowerCase());
    });
});

// Выбор участника
const toggleParticipantSelection = (participant) => {
    let index = props.allSelected.findIndex(p => p.id === participant.id);
    if (index === -1) {
        emit('addParticipant', participant);
    } else {
        emit('deleteParticipant', participant);
    }
};

// Выбор всех чекбоксов
const selectAllCheckboxes = (e) => {
    participants.value.forEach((participant) => {
        if (e.target.checked) {
            if (!props.allSelected.some((p) => p.id === participant.id)) {
                emit('addParticipant', participant);
            }
        } else {
            const index = props.allSelected.findIndex((p) => p.id === participant.id);
            if (index !== -1) {
                emit('deleteParticipant', participant);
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
