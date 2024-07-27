<template>
    <MainLayout :username="username" :isAdmin="isAdmin">
        <ConfirmModal
            v-show="confirmModalIsOpen"
            @cancel="confirmModalIsOpen = false"
            @confirm="useTemplate"
        />
        <ErrorModal
            v-show="errorModalMessage !== ''"
            :message="errorModalMessage"
            @cancel="errorModalMessage = ''"
        />
        <div class="createMeeting">
            <div class="createMeeting__container">
                <Templates
                    :templates="templates"
                    @open="onUseTemplate"
                />
                <div class="createMeeting__content">
                    <h1>
                        Создание собрания
                    </h1>
                    <div>
                        <BasicInfo
                            :data="info"
                            @updateData="updateInfo"
                        />
                        <Participants
                            :data="participants"
                            :persons="persons"
                            @sendBasicInfo="sendBasicInfo"
                        />
                    </div>
                    <div class="createMeeting__footer">
                        <div class="footer__checkboxes">
                            <div v-for="(checkbox, index) in checkboxes" :key="index">
                                <label>
                                    <input
                                        v-model="selectedCheckbox"
                                        type="radio"
                                        :name="checkbox.name"
                                        :id="checkbox.id"
                                        :value="checkbox.id"
                                    >
                                    {{ checkbox.label }}
                                </label>
                            </div>
                        </div>
                        <button
                            :disabled="!selectedCheckbox"
                            @click="save"
                        >
                            Сохранить
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>


<script setup>
import Templates from "../../../components/forms/Templates.vue";
import Participants from "../../../components/forms/Participants.vue";
import BasicInfo from "../../../components/forms/BasicInfo.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import { defineProps, ref } from "vue";
import MeetingsApi from "../../../shared/api/meetingsApi";
import ConfirmModal from "../../../shared/common/ConfirmModal.vue";
import ErrorModal from "../../../components/blocks/ErrorModal.vue";
import FormatDate from "../../../shared/utils/formatDate";

const props = defineProps({
    username: String,
    templates: {
        type: Array,
        default: () => []
    },
    csrf_token: String,
    isAdmin: Boolean,
});

const info = ref([
    {
        name: '',
        place: '',
        time: '',
        date: '',
    }
]);

const participants = ref([]);
const persons = ref([]);
const meetingId = ref(0);
let confirmModalIsOpen = ref(false);
let templateToBeUsed = ref();
let errorModalMessage = ref('');

const checkboxes = [
    {id: 'template', name: 'template', label: 'Шаблон'},
    {id: 'draft', name: 'draft', label: 'Черновик'},
    {id: 'meeting', name: 'meeting', label: 'Собрание'},
];

const selectedCheckbox = ref('meeting');

const onUseTemplate = (id) => {
    confirmModalIsOpen.value = true;
    templateToBeUsed.value = id;
}

const useTemplate = () => {
    confirmModalIsOpen.value = false;
    const index = props.templates.findIndex((item) => item.id === templateToBeUsed.value);
    const date = FormatDate.format(props.templates[index].date);
    info.value = [props.templates[index]];
    info.value[0].date = date;

    MeetingsApi.getTemplateDetails(templateToBeUsed.value)
        .then(response => {
            participants.value = response.data;
            participants.value.forEach(group => {
                group.position = group.group_position;
            })
        }).catch(error => {
            console.log(error);
        })
}

const sendBasicInfo = () => {
    MeetingsApi.sendBasicInfo({
            name: info.value[0].name,
            place: info.value[0].place,
            time: info.value[0].time,
            date: info.value[0].date,
            csrf_token: props.csrf_token,
        }
    ).then(response => {
        persons.value = response.data.persons;
        meetingId.value = response.data.meeting.id;
    });
}

const save = () => {
    const details = [];
    participants.value.forEach(group => {
        details.push({
            name: group.name,
            work_group_id: group.group_id,
            position: group.position,
            participants: group.participants.map((item, index) => ({
                person_id: item.person_id !== undefined ? item.person_id : item.id,
                position: index + 1,
            }))
        })
    });

    const data = {
        csrf_token: props.csrf_token,
        meeting_id: meetingId.value,
        name: info.value[0].name,
        place: info.value[0].place,
        time: info.value[0].time === '' ? null : info.value[0].time,
        date: info.value[0].date === '' ? null : info.value[0].date,
        meeting_type: selectedCheckbox.value,
        details: details,
    };

    if (!checkForErrors(data)) {
        return;
    }

    MeetingsApi.saveMeeting(data)
        .then(response => {
            window.location.href = data.meeting_type === 'template' ? '/templs' :
                (data.meeting_type === 'draft' ? '/main_page?tab=drafts' : '/main_page');
        }).catch(error => {
        console.log('Error:', error);
    })
}

const updateInfo = (updatedInfo) => {
    info.value[0][updatedInfo.id] = updatedInfo.value;
}

const checkForErrors = (data) => {
    const areAllFieldsEmpty = (
        (data.name === '' || data.name === null) &&
        (data.place === '' || data.place === null) &&
        (data.time === '' || data.time === null) &&
        (data.date === '' || data.date === null) &&
        data.details.length === 0
    );
    const isAtLeastOneFieldEmpty = (
        (data.name === '' || data.name === null) ||
        (data.place === '' || data.place === null) ||
        (data.time === '' || data.time === null) ||
        (data.date === '' || data.date === null) ||
        data.details.length === 0
    );

    if (areAllFieldsEmpty) {
        if (data.meeting_type === 'meeting' || data.meeting_type === 'template') {
            errorModalMessage.value = 'Заполните всю информацию и добавьте хотя бы одну группу';
        } else {
            errorModalMessage.value = 'Заполните хотя бы одно поле';
        }
        return false;
    } else if (isAtLeastOneFieldEmpty && (data.meeting_type === 'meeting' || data.meeting_type === 'template')) {
        errorModalMessage.value = 'Заполните всю информацию и добавьте хотя бы одну группу';
        return false;
    }
    return true;
}
</script>

<style lang="scss">

input[type="checkbox"]:checked {
    accent-color: #9A41FE;
}

.createMeeting {
    height: 80vh;
    font-weight: lighter;
}

.createMeeting__container {
    height: 100%;
    display: grid;
    grid-template-columns: 20% 79%;
    gap: 15px;
    margin-top: 20px;
}

.createMeeting__content {
    border: solid 1px #dddddd;
    border-radius: 5px;
    position: relative;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}


h1 {
    position: relative;
    padding: 0 0 20px 20px;
    border-bottom: #2C2C2D solid 1px;

}

.rotated {
    transform: rotate(180deg);
}

button {
    color: white;
    background-color: #6C11C9;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 20px;
}


form {
    div {
        display: flex;
        flex-direction: column;
    }

    div {
        label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="time"],
        input[type="date"] {
            padding: 5px;
            margin-bottom: 10px;
            width: 50%;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
    }
}

img {
    cursor: pointer;
}

.createMeeting__footer {
    display: flex;
    justify-content: space-between;
    padding: 20px 20px 20px 0;
    border-top: #2C2C2D solid 1px;
    margin-top: auto;
}

.footer__checkboxes {
    display: flex;
    gap: 20px;
    align-items: center;
    padding-left: 20px;
}

</style>
