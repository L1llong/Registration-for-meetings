<template>
    <div class="markModal">
        <div class="markModal__container">
            <div class="markModal__header">
                <hr @click="$emit('close-markModal')">
                <h1>
                    {{ participantIndex }}
                    {{ participantName }}
                </h1>
            </div>
            <div class="markModal__nav">
        <span
            v-for="(item, index) in nav_items"
            :key="nav_items[index].id"
            :class="{ 'active': nav_active === item.value }"
            @click="emit('switch-tab', item.name)"
        >
            {{ item.name }}
        </span>
            </div>
            <div class="markModal__body">
                <div
                    v-show="nav_active === 'holiday'"
                    :key="'holiday'"
                    class="markModal__body-holiday"
                >
                    <div class="holiday__date">
                        <label>
                            Конец отпуска:
                        </label>
                        <input
                            type="text"
                            placeholder="Выберите дату"
                            v-model="participantData.holidayDate"
                            @click="showCalendar = !showCalendar"
                        />
                        <div v-show="showCalendar" class="holiday__calendar-container">
                            <Calendar
                                :rows="2"
                                @dayclick="handleDayClick"
                                class="calendar-container__calendar"
                            />
                            <div
                                class="calendar-container__close-btn"
                                @click="showCalendar = false"
                            >
                                Закрыть
                            </div>
                        </div>
                    </div>
                    <div class="assistant__select">
                        <div>
                            <div
                                class="assistant__select-row"
                                @click="toggleAssistant"
                            >
                                Все заместители
                                <img src="/js/assets/img/Vector.svg" alt="">
                            </div>
                            <div v-if="selectIsHidden">
                                <div
                                    v-for="(assistant, index) in assistants"
                                    :key="index"
                                    class="select-row__item"
                                >
                                    <input
                                        type="checkbox"
                                        :id="assistant.name"
                                        :value="assistant.id"
                                        v-model="participantData.selectedAssistants"
                                    >
                                    <label :for="assistant.name">
                                        {{ assistant.name }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="comment">
            <span>
                Комментарий:
            </span>
            <input
                type="text"
                placeholder="Введите комментарий"
                class="input input-comment"
                v-model="participantData.comment"
            >
          </div>
          <br>
          <button
              class="mark-btn"
              @click="markHoliday"
          >
            Отметить
          </button>
        </div>
        <div
            v-show="nav_active === 'trip'"
            :key="'trip'"
            class="markModal__body-trip"
        >
          <div class="trip-place">
            <span>
                Место командировки:
            </span>
            <form action="" method="post">
              <p>
                <select
                    size="1"
                    @change="handleSelectChange($event)"
                    v-model="participantData.tripPlace"
                >
                  <option value="Москва">
                    Москва
                  </option>
                  <option value="Альметьевск">
                    Альметьевск
                  </option>
                  <option value="Санкт-Петербург">
                    Санкт-Петербург
                  </option>
                  <option value="Нет варианта">
                    Нет варианта
                  </option>
                </select>
              </p>
            </form>
          </div>
          <input
              v-show="showInput"
              type="text"
              placeholder="Введите город"
              style="margin-bottom: 100px;"
              v-model="participantData.otherCity"
              class="input input-comment"
          >
          <div class="assistant__select">
            <div>
              <div
                  class="assistant__select-row"
                  @click="toggleAssistant"
              >
                Все заместители
                <img src="/js/assets/img/Vector.svg" alt="">
              </div>
              <div v-if="selectIsHidden">
                <div
                    v-for="(assistant, index) in assistants"
                    :key="index"
                    class="select-row__item"
                >
                  <input
                      type="checkbox"
                      :id="assistant.name"
                      :value="assistant.id"
                      v-model="participantData.selectedAssistants"
                  >
                  <label :for="assistant.name">
                    {{ assistant.name }}
                  </label>
                </div>
              </div>
            </div>
          </div>
          <div class="comment">
            <span>
                Комментарий:
            </span>
            <input
                type="text"
                placeholder="Введите комментарий"
                class="input input-comment"
                v-model="participantData.comment"
            >
          </div>
          <br>
            <button
                class="mark-btn"
                @click="markTrip"
            >
                Отметить
            </button>
        </div>
        <div
            v-show="nav_active === 'illness'"
            class="markModal__body-illness"
            :key="'illness'"
        >
          <div class="assistant__select">
            <div>
              <div
                  class="assistant__select-row"
                  @click="toggleAssistant"
              >
                Все заместители
                <img src="/js/assets/img/Vector.svg" alt="">
              </div>
              <div v-if="selectIsHidden">
                <div
                    v-for="(assistant, index) in assistants"
                    :key="index"
                    class="select-row__item"
                >
                  <input
                      type="checkbox"
                      :id="assistant.name"
                      :value="assistant.id"
                      v-model="participantData.selectedAssistants"
                  >
                  <label :for="assistant.name">
                    {{ assistant.name }}
                  </label>
                </div>
              </div>
            </div>
          </div>
          <div class="comment">
            <span>
                Комментарий:
            </span>
            <input
                type="text"
                placeholder="Введите комментарий"
                class="input input-comment"
                v-model="participantData.comment"
            >
          </div>
          <br>
            <button
                class="mark-btn"
                @click="markIllness"
            >
                Отметить
            </button>
        </div>
        <div
            v-show="nav_active === 'other'"
            class="markModal__body-other"
            :key="'other'"
        >
            <div class="assistant__select">
                <div>
                    <div
                        class="assistant__select-row"
                        @click="toggleAssistant"
                    >
                        Все заместители
                        <img src="/js/assets/img/Vector.svg" alt="">
                    </div>
                    <div v-if="selectIsHidden">
                        <div
                            v-for="(assistant, index) in assistants"
                            :key="index"
                            class="select-row__item"
                        >
                            <input
                                type="checkbox"
                                :id="assistant.name"
                                :value="assistant.id"
                                v-model="participantData.selectedAssistants"
                            >
                            <label :for="assistant.name">
                                {{ assistant.name }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="another-reason__select">
                <div>
                    <input
                        type="radio"
                        :id="'agreed'"
                        :value="'Согласовано.'"
                        v-model="participantData.anotherReason"
                    >
                    <label :for="'agreed'">
                        Согласовано
                    </label>
                </div>
                <div>
                    <input
                        type="radio"
                        :id="'agreedWithManagement'"
                        :value="'Согласовано с руководством'"
                        v-model="participantData.anotherReason"
                    >
                    <label :for="'agreedWithManagement'">
                        Согласовано с руководством
                    </label>
                </div>
            </div>
          <div class="comment">
            <input
                type="text"
                placeholder="Введите комментарий"
                class="input input-comment"
                v-model="participantData.comment"
            >
          </div>
          <br>
            <button
                class="mark-btn"
                @click="markOther"
            >
                Отметить
            </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import {ref, defineProps, defineEmits, computed} from 'vue';
import MarkApi from "../../shared/api/markApi";
import { Calendar } from "v-calendar";
import 'v-calendar/style.css'

const props = defineProps({
    participantIndex: String,
    participantName: String,
    participants: Array,
    assistants: Array,
    participantData: Object,
    meetingId: Number,
});

const emit = defineEmits(['mark-participant', 'close-markModal', 'switch-tab', 'show-city-input']);

let showCalendar = ref(false);

const formatDate = (date) => {
    const d = new Date(date);
    let month = '' + (d.getMonth() + 1);
    let day = '' + d.getDate();
    const year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [day, month, year].join('/');
}
const handleDayClick = (day) => {
    showCalendar.value = false;
    props.participantData.holidayDate = formatDate(day.date);
}

let showInput = computed(() => props.participantData.otherCity !== '');

function handleSelectChange(event) {
    if (event.target.value === 'Нет варианта') {
        emit('show-city-input', true);
    } else  {
        emit('show-city-input', false);
    }
}

let selectIsHidden = ref(true);
const toggleAssistant = () => {
    selectIsHidden.value = !selectIsHidden.value;
}

const setActiveTab = computed(() => {
    if (props.participantData.reason === 'Отпуск') {
        return 'holiday';
    } else if (props.participantData.reason === 'Командировка') {
        return 'trip';
    } else if (props.participantData.reason === 'Болезнь') {
        return 'illness';
    } else if (props.participantData.reason === 'Другое') {
        return 'other';
    } else {
        return 'holiday';
    }
})

let nav_active = ref(setActiveTab);

let nav_items = ref([
    {id: 1, value: 'holiday', name: 'Отпуск'},
    {id: 2, value: 'trip', name: 'Командировка'},
    {id: 3, value: 'illness', name: 'Болезнь'},
    {id: 4, value: 'other', name: 'Другое'},
])

const sendEmitsWhenMarked = () => {
    emit('mark-participant', props.participantName);
    emit('close-markModal');
}

const markHoliday = () => {
    if (props.participantData.holidayDate !== '') {
        try {
            const date = props.participantData.holidayDate;
            const markInfo = {
                participant_id: props.participantData.id,
                reason: 'Отпуск',
                date: date,
                comment: props.participantData.comment,
                assistant: props.participantData.selectedAssistants,
            };
            MarkApi.markPresence(markInfo, props.meetingId)
                .then((response) => {
                    console.log(response);
                    sendEmitsWhenMarked();
                }).catch(error => {
                console.log(error);
            })
        } catch (error) {
            console.log(error);
        }
    }
}

const markTrip = () => {
    if (props.participantData.tripPlace !== '' || props.participantData.otherCity !== '') {
        const markInfo = {
            participant_id: props.participantData.id,
            reason: 'Командировка',
            comment: props.participantData.comment,
            assistant: props.participantData.selectedAssistants,
            city: props.participantData.otherCity.trim() || props.participantData.tripPlace.trim(),
        };
        MarkApi.markPresence(markInfo, props.meetingId)
            .then((response) => {
                console.log(response);
                sendEmitsWhenMarked();
            }).catch(error => {
            console.log(error);
        })
    }
}

const markIllness = () => {
    if (props.participantData.selectedAssistants.length > 0) {
        const markInfo = {
            participant_id: props.participantData.id,
            reason: 'Болен',
            comment: props.participantData.comment,
            assistant: props.participantData.selectedAssistants,
        };
        MarkApi.markPresence(markInfo, props.meetingId)
            .then((response) => {
                console.log(response);
                sendEmitsWhenMarked();
            }).catch(error => {
            console.log(error);
        })
    }
}

const markOther = () => {
    if (props.participantData.comment !== '' && props.participantData.anotherReason !== '') {
        const markInfo = {
            participant_id: props.participantData.id,
            reason: 'Другое',
            anotherReason: props.participantData.anotherReason,
            comment: props.participantData.comment,
            assistant: props.participantData.selectedAssistants,
        };
        MarkApi.markPresence(markInfo, props.meetingId)
            .then((response) => {
                console.log(response);
                sendEmitsWhenMarked();
            }).catch(error => {
            console.log(error);
        })
    }
}

</script>

<style lang="scss">
@media (max-width: 1031px) {

    .vc-bordered {
        width: 100%;
        height: 100%;
        overflow: auto;
    }

    .vc-header {
        height: 100px !important;
        margin-bottom: 40px !important;
    }

    .vc-header .vc-arrow {
        width: 100px !important;
        height: 100px !important;
    }

    .vc-base-icon {
        width: 100px !important;
        height: 100px !important;
    }

    .vc-weekday {
        font-size: xxx-large !important;
        line-height: unset !important;
    }

    .vc-day-box-center-center {
        padding: 50px !important;
    }

    .vc-day-content {
        font-size: xxx-large !important;
    }

    h1 {
        font-size: 60px !important;
    }

    span {
        display: block;
        padding: 5px 10px !important
    }

    .markModal {
        top: unset !important;
        left: unset !important;
        bottom: 0 !important;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .markModal__container {
        width: 100% !important;
        height: unset !important;
    }

    .markModal__nav {
        padding: 20px 0 !important;
    }

    .markModal__body {
        font-size: xxx-large !important;
        margin-top: 100px !important;

        input {
            border: 1px solid;
            border-radius: 10px;
            padding: 20px;
        }

        .input-comment {
            width: 95% !important;
            margin-top: 20px;
            height: 100px;
            margin-bottom: 100px;
        }

        .mark-btn {
            width: 100% !important;
            font-size: unset !important;
            margin: 0 0 100px 0 !important;
            height: 100px;
        }

        select {
            border: 1px solid;
            border-radius: 10px;
            padding: 10px;
        }
    }


    .holiday__date {
        input {
            width: unset !important;
        }
    }

    .assistant__select {
        margin-top: 100px !important;

        .assistant__select-row {
            img {
                width: 40px !important;
                margin-left: 15px !important;
            }
        }

        .select-row__item {
            margin-top: 50px !important;
        }
    }


    .markModal__body-illness {
        .assistant__select {
            margin-top: unset !important;
        }
    }

    input[type=checkbox] {
        width: 50px !important;
        height: 50px !important;
    }

    .comment {
        margin-top: 100px !important;
        display: block !important;
        justify-content: unset !important;
        align-items: unset !important;
    }
}

@media (min-width: 1032px) {
    .default-header {
        position: relative !important;
    }
}

.holiday__calendar-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    button {
        background-color: unset !important;
        span {
            margin-top: unset !important;
            padding: unset !important;
        }
    }
}

.calendar-container__calendar {
    width: 100%;
    height: 90%;
}

.calendar-container__close-btn {
    color: white;
    background-color: #6C11C9;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-size: 60px;
}

.comment {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;

    span {
        padding: unset !important;
    }

    input {
        width: 400px;
    }
}

.assistant__select {
    display: inline-block;
    border: 1px solid #dddddd !important;
    border-radius: 10px;
    margin-top: 20px;

    .assistant__select-row {
        display: flex;
        align-items: center;

        img {
            width: 18px;
            margin-left: 10px;
        }
    }

    .select-row__item {
        margin-top: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
    }
}

.markModal {
    position: fixed;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: flex-end;
}

.markModal__container {
    background-color: #ffffff;
    border: 1px solid #ccc;
    border-radius: 20px;
    width: 50%;
    position: relative;
}

.markModal__header {
    display: grid;
    justify-content: center;
    border-bottom: 1px solid #888888;
}

.markModal__nav {
    display: flex;
    justify-content: center;
    border-bottom: 1px solid #888888;
}

.markModal__body {
    margin-top: 30px;
    padding: 0 50px;
}

.markModal__body-holiday {
    .holiday__date {
        display: flex;
        justify-content: space-between;
        align-items: center;

        input {
            width: 400px;
        }
    }
}

.markModal__body-trip {
    span {
        padding: unset !important;
    }

    .trip-place {
        display: flex;
        text-align: left;
        justify-content: space-between;
        align-items: center;
    }

}

.input-comment {
    width: 100%;
}

hr {
    width: 10%;
    border-width: thick;
    border-color: #dddddd;
}

input[type=checkbox], .another-reason__select input[type=radio] {
  width: 50px;
  height: 50px;
}

span {
    font-size: unset !important;
}

.another-reason__select div {
    padding: 20px;
}

.mark-btn {
    width: 100%;
    margin: 20px 0;
}

</style>
