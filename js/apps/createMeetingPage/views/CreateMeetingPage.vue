<template>
    <MainLayout :username="props.username">
        <div class="createMeeting">
            <div class="createMeeting__container">
                <Templates
                    :templates="templates"
                    @open="useTemplate"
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
                            <div>
                                <label>
                                    <input
                                        type="checkbox"
                                        name="шаблон"
                                        id="template"
                                    >
                                    Шаблон
                                </label>
                            </div>
                            <div>
                                <label>
                                    <input
                                        type="checkbox"
                                        name="Черновик"
                                        id="draft">
                                    Черновик
                                </label>
                            </div>
                            <div>
                                <label>
                                    <input
                                        type="checkbox"
                                        name="Запланированные"
                                        id="planned">
                                    Создать собрание
                                </label>
                            </div>
                        </div>
                        <button @click="save">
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

const props = defineProps({
    username: String,
    templates: {
        type: Array,
        default: () => []
    }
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

const useTemplate = (id) => {
    const index = props.templates.findIndex((item) => item.id === id);
    info.value = [props.templates[index]];

    MeetingsApi.getTemplateDetails(id)
        .then(response => {
            participants.value = response.data;
        }).catch(error => {
            console.log(error);
    })
}

const sendBasicInfo = () => {
    console.log({
                name: info.value[0].name,
                place: info.value[0].place,
                time: info.value[0].time,
                date: info.value[0].date,
            });
    // MeetingsApi.sendBasicInfo({
    //         name: info.value[0].name,
    //         place: info.value[0].place,
    //         time: info.value[0].time,
    //         date: info.value[0].date,
    //     }
    // ).then(response => {
    //     persons.value = response.data.persons;
    //     meetingId.value = response.data.meeting.id;
    // });
}

const save = () => {
    const details = [];
    participants.value.forEach(group => {
        details.push({
            name: group.name,
            work_group_id: group.group_id,
            position: group.group_position,
            participants: group.participants.map(item => ({
                person_id: item.person_id !== undefined ? item.person_id : item.id,
                position: item.position,
            }))
        })
    });

    const data = {
        meeting_id: meetingId.value,
        name: info.value[0].name,
        place: info.value[0].place,
        time: info.value[0].time,
        date: info.value[0].date,
        meeting_type: 'draft',
        details: details,
    };

    console.log(data);

    // MeetingsApi.saveMeeting(data)
    //     .then(response => {
    //         console.log(response);
    //     }).catch(error => {
    //         console.log('Error:', error);
    // })
}

const updateInfo = (updatedInfo) => {
    info.value[0][updatedInfo.id] = updatedInfo.value;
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
