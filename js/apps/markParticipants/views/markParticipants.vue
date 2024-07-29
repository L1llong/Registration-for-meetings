<template>
    <DefaultHeader :username="username" :isAdmin="isAdmin"/>
    <div class="markParticipants">
        <div class="markParticipants__header">
            <h1>
                {{ info.name }}
            </h1>
            <span>{{ info.date }}</span>
            <span>{{ info.time }}</span>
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
            <h4>Отметить</h4>
        </span>
                <span
                    :class="{ 'active': activeTab === 'marked' }"
                    @click="handleClick('marked')"
                >
            <h4>Отмечены</h4>
        </span>
            </div>
            <div class="markParticipants__content-body">
                <div
                    v-for="(participant, index) in displayedParticipants"
                    :key="index + '_' + participant.id"
                    class="content-body__items"
                    :class="{ 'being-edited': markInfo.find(el => el.id === participant.id).isBeingEdited }"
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
                        Переключить
                    </label>
                </div>
            </div>
        </div>
    </div>
    <MarkModal
        v-if="isHiddenModal"
        :participant-name="selectedParticipantName"
        :participant-index="selectedParticipantIndex"
        :assistants="assistants"
        :participantData="participantData"
        :meeting-id="info.id"
        @close-markModal="closeMarkModal"
        @mark-participant="markParticipantInList"
    />
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
import MarkModal from "../../../components/forms/MarkModal.vue";
import {ref, onMounted, onUnmounted, computed, defineProps} from 'vue';

import MarkApi from "../../../shared/api/markApi";

const ws = new WebSocket('ws://172.18.141.119:8009');

ws.onopen = () => {
    console.log('WebSocket connection established');
};

ws.onmessage = (event) => {
    const data = JSON.parse(event.data);
    if (data.type === 'updateParticipant') {
        const participant = data.participant;
        const index = participants.value.findIndex(p => p.id === participant.id);
        if (index !== -1) {
            if (participant.checked) {
                markedParticipants.value.unshift({...participant});
                participants.value.splice(index, 1);
            } else {
                participants.value[index] = {...participant};
            }
        } else {
            const markedIndex = markedParticipants.value.findIndex(p => p.id === participant.id);
            if (markedIndex !== -1) {
                if (!participant.checked) {
                    participants.value.unshift({...participant});
                    markedParticipants.value.splice(markedIndex, 1);
                } else {
                    markedParticipants.value[markedIndex] = {...participant};
                }
            }
        }
        const markInfoEntry = markInfo.value.find(el => el.id === participant.id);
        if (markInfoEntry) {
            markInfoEntry.isBeingEdited = participant.isBeingEdited || false;
        }
    }
};

ws.onerror = (error) => {
    console.error('WebSocket error:', error);
};

ws.onclose = () => {
    console.log('WebSocket connection closed');
};

const props = defineProps({
    username: String,
    participants: {
        type: Array,
        default: () => [],
    },
    info: {
        type: Object,
        default: () => {
        },
    },
    isAdmin: Boolean,
});

let allParticipants = computed(() => {
    for (let id in props.participants) {
        props.participants[id].isPresent = props.participants[id].isPresent !== "";
        props.participants[id].checked = props.participants[id].checked !== "";
    }
    return props.participants;
});

let participants = ref(allParticipants.value.filter(participant => {
    if (!participant.checked) {
        return participant;
    }
}));

let markedParticipants = ref(allParticipants.value.filter(participant => {
    if (participant.checked) {
        return participant;
    }
}));

const markInfo = ref(allParticipants.value.map(el => {
    return {
        id: el.id,
        isBeingEdited: false,
        lastActiveTab: '',
        tripPlace: ['Москва', 'Санкт-Петербург', 'Альметьевск'].includes(el.city) ? el.city : '',
        otherCity: ['Москва', 'Санкт-Петербург', 'Альметьевск'].includes(el.city) ? '' : el.city,
    }
}));

let activeTab = ref('all');
const isHiddenModal = ref(false);
let selectedParticipantName = ref('');
let selectedParticipantIndex = ref('');
const searchQuery = ref('');
let participantData = ref({});


const markParticipant = (participant) => {
    participant.checked = !participant.checked;

    MarkApi.markPresence({
        participant_id: participant.id,
        isPresent: participant.checked,
        reason: '',
    }, props.info.id).then(response => {
        console.log(response);
    }).catch(error => {
        console.log(error);
    });

    if (participant.checked) {
        markedParticipants.value.unshift(participant);
        participants.value.splice(participants.value.indexOf(participant), 1);
    } else {
        participants.value.unshift(participant);
        markedParticipants.value.splice(markedParticipants.value.indexOf(participant), 1);
        participant.holidayDate = '';
        participant.selectedAssistants = [];
        participant.comment = '';
        markInfo.value.find(el => el.id === participant.id).tripPlace = '';
        markInfo.value.find(el => el.id === participant.id).otherCity = '';
    }
    ws.send(JSON.stringify({ type: 'updateParticipant', participant }));
}

const closeMarkModal = () => {
    const participant = participants.value.find(p => p.name === selectedParticipantName.value);
    if (!participant) {
        // Если участник не найден в "Отметить", ищем в "Готово"
        const markedParticipant = markedParticipants.value.find(p => p.name === selectedParticipantName.value);
        if (markedParticipant) {
            markInfo.value.find(el => el.id === markedParticipant.id).isBeingEdited = false;
            ws.send(JSON.stringify({
                type: 'updateParticipant',
                participant: {
                    ...markedParticipant,
                    isBeingEdited: false // Обновляем состояние isBeingEdited
                }
            }));
        }
    } else {
        markInfo.value.find(el => el.id === participant.id).isBeingEdited = false;
        ws.send(JSON.stringify({
            type: 'updateParticipant',
            participant: {
                ...participant,
                isBeingEdited: false // Обновляем состояние isBeingEdited
            }
        }));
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
        markInfo.value.find(el => el.id === participant.id).isBeingEdited = false;
        ws.send(JSON.stringify({ type: 'updateParticipant', participant }));
    }
    isHiddenModal.value = false;
}

let assistants = ref([]);
const openModal = (participant, index) => {
    markInfo.value.find(el => el.id === participant.id).isBeingEdited = true;
    ws.send(JSON.stringify({
        type: 'updateParticipant',
        participant: {
            ...participant,
            isBeingEdited: true // Добавляем информацию о редактировании
        }
    }));
    selectedParticipantName.value = participant.name;
    selectedParticipantIndex.value = index + '.';
    assistants.value = participant.assistants;
    participantData.value = {
        ...participant,
        anotherReason: participant.anotherReason || '',
        comment: participant.comment || '',
        selectedAssistants: participant.selectedAssistants || [],
        holidayDate: participant.holidayDate || '',
        tripPlace: markInfo.value.find(el => el.id === participant.id).tripPlace || 'Москва',
        otherCity: markInfo.value.find(el => el.id === participant.id).otherCity || '',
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

const handleClick = (tab) => {
    activeTab.value = tab;
}
</script>

<style lang="scss">
@import "../../../assets/styles/scss/reset.scss";

@media (max-width: 1031px) {
    .markParticipants {
        width: 100% !important;
        font-size: 25px;
        margin: unset !important;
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
        width: 97% !important;
    }

    .markParticipants__content-body {
        font-size: xxx-large !important;

        .content-body__items {
            gap: 20px;
            padding: 30px 10px !important;
            margin-bottom: 80px !important;

            label {
                width: 100px !important;
                height: 50px !important;
            }

            label:after {
                top: 10px !important;
                width: 30px !important;
                height: 30px !important;
            }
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
    width: 50%;
    padding: 0 20px;
    margin: 100px auto 0 auto;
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
    font-size: 18px;
    overflow-y: auto;

    .content-body__items {
        display: flex;
        align-items: center;
        border: #CFCED4 1px solid;
        border-radius: 10px;
        padding: 20px;
        background: #F0F0F3;
        margin-bottom: 30px;

        input[type=checkbox] {
            height: 0;
            width: 0;
            visibility: hidden;
            margin-left: auto;
        }

        label {
            cursor: pointer;
            text-indent: -9999px;
            width: 50px;
            height: 25px;
            background: grey;
            display: block;
            border-radius: 100px;
            position: relative;
        }

        label:after {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            width: 15px;
            height: 15px;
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
    width: 95%;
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



