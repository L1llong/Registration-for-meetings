<template>
    <MainLayout :username="props.username">
        <div class="createMeeting">
            <div class="createMeeting__container">
                <h1>
                    Редактирование собрания
                </h1>
                <div class="createMeeting__content">
                    <BasicInfo
                        :data="info"
                        @updateData="updateInfo"
                    />
                    <Participants
                        :data="participants"
                        :persons="persons"
                        :is-participants-visible="true"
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
        <div class="createMeeting__footer">
          <div class="footer__checkboxes">
            <div v-for="(checkbox, index) in checkboxes" :key="index">
              <label>
                <input
                    type="radio"
                    :name="checkbox.name"
                    :id="checkbox.id"
                    v-model="selectedCheckbox"
                    :value="checkbox.id"
                >
                {{ checkbox.label }}
              </label>
            </div>
          </div>
          <button
              @click="save"
              :disabled="!selectedCheckbox"
          >
            Сохранить
          </button>
        </div>
      </div>
    </div>
  </MainLayout>
</template>


<script setup>
import Participants from "../../../components/forms/Participants.vue";
import BasicInfo from "../../../components/forms/BasicInfo.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import {defineProps, ref} from "vue";
import MeetingsApi from "../../../shared/api/meetingsApi";
import FormatDate from "../../../shared/utils/formatDate";

const props = defineProps({
  username: String,
  meeting: {
    type: Array,
    default: () => []
  },
  persons: {
    type: Array,
    default: () => []
  },
});

const info = ref([
  {
    name: props.meeting['name'],
    place: props.meeting['place'],
    time: props.meeting['time'],
    date: FormatDate.format(props.meeting['date']),
  }
]);

const participants = ref(props.meeting['participants']);
const persons = ref(props.persons);
const meetingId = ref(props.meeting['id']);

const checkboxes = [
    {id: 'template', name: 'template', label: 'Шаблон'},
    {id: 'draft', name: 'draft', label: 'Черновик'},
    {id: 'meeting', name: 'meeting', label: 'Создать собрание'},
];

const selectedCheckbox = ref(
    props.meeting['status'] === "Шаблон" ? 'template' :
        (props.meeting['status'] === "Черновик" ? 'draft' : 'meeting')
);

const updateInfo = (updatedInfo) => {
  info.value[0][updatedInfo.id] = updatedInfo.value;
}

const save = () => {
    const details = [];
    participants.value.forEach(group => {
        details.push({
            name: group.name,
            work_group_id: group.group_id,
            position: group.position !== undefined ? group.position : group.group_position,
            participants: group.participants.map((item, index) => ({
                person_id: item.person_id !== undefined ? item.person_id : item.id,
                position: item.position !== undefined ? item.position : index + 1,
            }))
        })
    });

    const data = {
        meeting_id: meetingId.value,
        name: info.value[0].name,
        place: info.value[0].place,
        time: info.value[0].time,
        date: info.value[0].date,
        meeting_type: selectedCheckbox.value,
        details: details,
    };

    MeetingsApi.editMeeting(meetingId.value, data)
        .then(response => {
            window.location.href = data.meeting_type === 'template' ? '/templs' :
                (data.meeting_type === 'draft' ? '/main_page?tab=drafts' : '/main_page');
        }).catch(error => {
        console.log('Error:', error);
    })
  });

  const data = {
    meeting_id: meetingId.value,
    name: info.value[0].name,
    place: info.value[0].place,
    time: info.value[0].time,
    date: info.value[0].date,
    meeting_type: selectedCheckbox.value,
    details: details,
  };

  MeetingsApi.editMeeting(meetingId.value, data)
      .then(response => {
        window.location.href = data.meeting_type === 'template' ? '/templs' :
            (data.meeting_type === 'draft' ? '/main_page?tab=drafts' : '/main_page');
      }).catch(error => {
    console.log('Error:', error);
  })
}
</script>

<style lang="scss">

.createMeeting__footer {
  position: fixed;
  bottom: 0;
  width: 97%;
  background: white;
}


input[type="checkbox"]:checked {
  accent-color: #9A41FE;
}

.createMeeting {
  height: 80vh;
  font-weight: lighter;
}

.createMeeting__container {
  height: 100%;
  margin-top: 20px;
}

.createMeeting__content {
  border: solid 1px #dddddd;
  border-radius: 5px;
  position: relative;
  overflow-y: auto;
  flex-direction: column;
  display: grid;
  grid-template-columns: 50% 50%;
  height: 70vh;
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
            width: 70%;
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
