<template>
    <DefaultHeader/>
    <div class="markParticipants">
        <div class="markParticipants__header">
            <h1>
                Совещание у Раиса Республики Алтынстан
            </h1>
            <span>
                01.07.24
            </span>
            <span>
                08:00
            </span>
        </div>
        <input
            class="input-search"
            type="search"
            placeholder="Найти по имени"
            v-model="searchQuery"
        >
        <div class="markParticipants__content">
            <div class="markParticipants__content-header">
                <span
                    :class="{ 'active': activeTab === 'all' }"
                    @click="handleClick('all')"
                >
                    <h4>
                        Все
                    </h4>
                </span>
                <span
                    :class="{ 'active': activeTab === 'marked' }"
                    @click="handleClick('marked')"
                >
                    <h4>
                        Отмечены
                    </h4>
                </span>
            </div>
            <div class="markParticipants__content-body">
                <div
                    v-for="(participant, index) in displayedParticipants"
                    :key="index + '_' + participant.id"
                    class="content-body__items"
                    :class="{ 'being-edited': participant.isBeingEdited }"
                >
                    <div class="items__index"
                         @click="openModal(participant, index+1)"
                    >
                        {{ index + 1 + '.' }}
                    </div>
                    <div class="items__name"
                         @click="openModal(participant, index+1)"
                    >
                        {{ participant.name }}
                    </div>
                    <input
                        type="checkbox"
                        :checked="participant.checked"
                        :id="`switch-${participant.id}`"
                        @click="markParticipant(participant)"
                    />
                    <label
                        :for="`switch-${participant.id}`"
                    >
                        Toggle
                    </label>
                </div>
            </div>
        </div>
    </div>
    <markModal
        v-if="isHiddenModal"
        :participant-name="selectedParticipantName"
        :participant-index="selectedParticipantIndex"
        :assistants="assistants"
        :participantData="participantData"
        @close-markModal="closeMarkModal"
        @mark-participant="markParticipantInList"
    />
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
import MarkModal from "../../../components/forms/MarkModal.vue";
import { ref, onMounted, onUnmounted, computed } from 'vue';
import io from 'socket.io-client';

const socket = io('http://localhost:3000');

let activeTab = ref('all');
let markedParticipants = ref([]);
const isHiddenModal = ref(false);
let selectedParticipantName = ref('');
let selectedParticipantIndex = ref('');
const searchQuery = ref('');

onMounted(() => {
    socket.on('updateParticipant', (participant) => {

        const index = participants.value.findIndex(p => p.id === participant.id);
        if (index !== -1) {
            if (participant.checked) {
                // Участник должен быть перемещен в "ОТМЕЧЕНЫ"
                markedParticipants.value.unshift({ ...participant });
                participants.value.splice(index, 1);
            } else {
                // Участник должен быть обновлен в "ВСЕ"
                participants.value[index] = { ...participant };
            }
        } else {
            const markedIndex = markedParticipants.value.findIndex(p => p.id === participant.id);
            if (markedIndex !== -1) {
                if (!participant.checked) {
                    // Участник должен быть перемещен в "ВСЕ"
                    participants.value.unshift({ ...participant });
                    markedParticipants.value.splice(markedIndex, 1);
                } else {
                    // Участник должен быть обновлен в "ОТМЕЧЕНЫ"
                    markedParticipants.value[markedIndex] = { ...participant };
                }
            }
        }
    });
});

onUnmounted(() => {
    socket.disconnect();
});
const markParticipant = (participant) => {
    participant.checked = !participant.checked;
    if (participant.checked) {
        markedParticipants.value.unshift(participant);
        participants.value.splice(participants.value.indexOf(participant), 1);
    } else {
        participants.value.unshift(participant);
        markedParticipants.value.splice(markedParticipants.value.indexOf(participant), 1);
        participant.holidayEndDate = '';
        participant.selectedAssistants = [];
        participant.comment = '';
        participant.tripPlace = '';
        participant.otherCity = '';
    }
    socket.emit('updateParticipant', participant); // Отправляем изменения на сервер
}

const closeMarkModal = () => {
    const participant = participants.value.find(p => p.name === selectedParticipantName.value);
    if (!participant) {
        // Если участник не найден в "ВСЕ", ищем в "ОТМЕЧЕНЫ"
        const markedParticipant = markedParticipants.value.find(p => p.name === selectedParticipantName.value);
        if (markedParticipant) {
            markedParticipant.isBeingEdited = false;
            socket.emit('updateParticipant', markedParticipant); // Отправляем изменения на сервер
        }
    } else {
        participant.isBeingEdited = false;
        socket.emit('updateParticipant', participant); // Отправляем изменения на сервер
    }
    isHiddenModal.value = false;
}

const markParticipantInList = (participantName) => {
    const participant = participants.value.find(participant => participant.name === participantName);
    if (participant) {
        Object.assign(participant, participantData.value);
        participants.value.splice(participants.value.indexOf(participant), 1);
        markedParticipants.value.unshift(participant);
        participant.checked = true;
        participant.isBeingEdited = false;
        socket.emit('updateParticipant', participant);
    }
    isHiddenModal.value = false;
}

let participantData = ref({});
let assistants = ref([]);
const openModal = (participant, index) => {
    participant.isBeingEdited = true;
    socket.emit('updateParticipant', participant);
    selectedParticipantName.value = participant.name;
    selectedParticipantIndex.value = index + '.';
    assistants.value = participant.assistants;
    participantData.value = {
        ...participant,
        comment: participant.comment || '',
        selectedAssistants: participant.selectedAssistants || [],
        holidayEndDate: participant.holidayEndDate || '',
        tripPlace: participant.tripPlace || 'Москва',
        otherCity: participant.otherCity || '',
    };
    isHiddenModal.value = true;
}


const displayedParticipants = computed(() => {
    if (activeTab.value === 'all') {
        return participants.value.filter(participant => participant.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
    } else if (activeTab.value === 'marked') {
        return markedParticipants.value.filter(participant => participant.name.toLowerCase().includes(searchQuery.value.toLowerCase()));
    }
})


let participants = ref([
    {
        id: 1,
        name: 'Смирнов Федор Васильевич',
        checked: false,
        isBeingEdited: false,
        assistants: [
            { id: 1, name: 'Имя Фамилия 1' },
            { id: 2, name: 'Имя Фамилия 2' },
            { id: 3, name: 'Имя Фамилия 3' }
        ],
        holidayEndDate: '',
        selectedAssistants: [],
        tripPlace: '',
        otherCity: '',
        comment: '',
        lastActiveTab: ''
    },
    {
        id: 2,
        name: 'Иванов Иван Иванович',
        checked: false,
        isBeingEdited: false,
        assistants: [
            { id: 1, name: 'Имя Фамилия 4' },
            { id: 2, name: 'Имя Фамилия 5' },
            { id: 3, name: 'Имя Фамилия 6' }
        ],
        holidayEndDate: '',
        selectedAssistants: [],
        tripPlace: '',
        otherCity: '',
        comment: '',
        lastActiveTab: ''
    },
    {
        id: 3,
        name: 'Петров Петр Петрович',
        checked: false,
        isBeingEdited: false,
        assistants: [
            { id: 1, name: 'Имя Фамилия 7' },
            { id: 2, name: 'Имя Фамилия 8' },
            { id: 3, name: 'Имя Фамилия 9' }
        ],
        holidayEndDate: '',
        selectedAssistants: [],
        tripPlace: '',
        otherCity: '',
        comment: '',
        lastActiveTab: ''
    },
    {
        id: 4,
        name: 'Сидоров Сидор Сидорович',
        checked: false,
        isBeingEdited: false,
        assistants: [
            { id: 1, name: 'Имя Фамилия 10' },
            { id: 2, name: 'Имя Фамилия 11' },
            { id: 3, name: 'Имя Фамилия 12' }
        ],
        holidayEndDate: '',
        selectedAssistants: [],
        otherCity: '',
        tripPlace: '',
        comment: '',
        lastActiveTab: ''
    },
    {
        id: 5,
        name: 'Кузнецов Кузьма Кузнецович',
        checked: false,
        isBeingEdited: false,
        assistants: [
            { id: 1, name: 'Имя Фамилия 13' },
            { id: 2, name: 'Имя Фамилия 14' },
            { id: 3, name: 'Имя Фамилия 15' }
        ],
        holidayEndDate: '',
        selectedAssistants: [],
        tripPlace: '',
        otherCity: '',
        comment: '',
        lastActiveTab: 'holiday'
    },
]);

const handleClick = (tab) => {
    activeTab.value = tab
}
</script>

<style lang="scss">
@import "../../../assets/styles/scss/reset.scss";

@media (max-width: 1031px) {
    .default-header {
        width: 100%;
        font-size: 50px !important;

        nav.header-menu {
            display: unset;
            margin-left: unset;
        }

        ul li:nth-child(n+2) {
            display: none;
        }

        img.user-menu__img {
            width: 50px;
        }
    }

    .markParticipants {
        width: 100%;
        font-size: 25px;
    }

    .markParticipants__header {
        span {
            display: none;
        }

        button {
            font-size: 35px;
            margin-left: unset;
            width: 400px;
        }
    }

    .input-search {
        font-size: 35px;
        height: 90px !important;
    }

    .markParticipants__content-body {
        font-size: xxx-large !important;

        .content-body__items {
            gap: 20px;
        }
    }

    span {
        font-size: 50px !important;
    }
    h4 {
        font-size: unset !important;
    }
}

.markParticipants {
    padding: 0 20px;
    margin-top: 50px;
}

.markParticipants__header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}


.markParticipants__content {
    overflow-y: auto;
    border-radius: 10px;
    border: #CFCED4 1px solid;
    height: 80vh;
}

.markParticipants__content-header {
    text-align: center;
    margin: 20px 0;
    border-bottom: #CFCED4 1px solid;
    padding-bottom: 20px;

    span {
        cursor: pointer;
        display: inline-block;
        margin: 0;
    }
}

.markParticipants__content-body {
    font-size: xx-large;
    overflow-y: auto;

    .content-body__items {
        display: flex;
        align-items: center;
        border: #CFCED4 1px solid;
        border-radius: 10px;
        padding: 30px 10px;
        background: #F0F0F3;
        margin-bottom: 80px;

        input[type=checkbox] {
            height: 0;
            width: 0;
            visibility: hidden;
            margin-left: auto;
        }

        label {
            cursor: pointer;
            text-indent: -9999px;
            width: 100px;
            height: 50px;
            background: grey;
            display: block;
            border-radius: 100px;
            position: relative;
        }

        label:after {
            content: '';
            position: absolute;
            top: 10px;
            left: 5px;
            width: 30px;
            height: 30px;
            background: #fff;
            border-radius: 90px;
            transition: 0.1s;
        }

        input:checked + label {
            background: #9A41FE;
        }

        input:checked + label:after {
            left: calc(100% - 5px);
            transform: translateX(-100%);
        }

        label:active:after {
            width: 30px;
        }

    }
}

button {
    color: white;
    background-color: #6C11C9;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 20px;
    margin-left: auto;
}

.input-search {
    width: 97%;
    height: 40px;
    border-radius: 5px;
    padding: 4px 16px;
    font-weight: normal;
    border: #888888 1px solid;
    margin-bottom: 30px;
}

span {
    font-size: 18px;
    margin-top: 10px;
    padding: 10px 20px;
}

.active {
    background: #FCF6FF;
    color: #6C11C9;
    text-decoration: underline;
    text-underline-offset: 10px;
}

h4 {
    margin: 0;
    font-size: x-large;
}

.being-edited {
    border: 3px solid #6C11C9 !important;
    pointer-events: none; // Отключает взаимодействие с элементом
    opacity: 0.5;
}
</style>


