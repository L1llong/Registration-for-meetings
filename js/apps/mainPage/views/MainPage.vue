<template>
    <MainLayout>
        <div class="block--conteiner">
            <slot>
                <div class="main">
                    <aside>
                        <h1>Шаблоны</h1>
                    </aside>
                    <div class="main__content">
                        <h1>Создание собрания</h1>

                        <div class="main__content--container">
                            <div class="main__content--basic">
                                <div class="main__content--basicHeader" @click="toggleForm" style="cursor: pointer">
                                    <h2>Основная информация</h2>
                                    <img :class="{ rotated: isFormVisible }" src="/js/assets/img/Vector.svg" alt=""
                                         style="margin-left: 10px">
                                </div>
                                <transition name="slide">

                                    <form v-if="isFormVisible">
                                        <div v-for="(input, index) in inputs" :key="index">
                                            <label :for="input.id">{{ input.label }}</label>
                                            <input
                                                :type="input.type"
                                                :id="input.id"
                                                :name="input.name"
                                                v-if="input.isVisible"
                                                v-model="input.value"
                                                @keydown.enter="hideInputAndShowText(input)"
                                            >
                                            <span v-if="!input.isVisible"
                                                  @dblclick="showInputAgain(input)">{{ input.value }}</span>
                                            <br>
                                        </div>
                                    </form>
                                </transition>
                            </div>
                            <div class="main__content--participants">
                                <div class="main__content--basicHeader" @click="toggleParticipants"
                                     style="cursor: pointer">
                                    <h2>Участники</h2>
                                    <img :class="{ rotated: isParticipantsVisible }" src="/js/assets/img/Vector.svg"
                                         alt="" style="margin-left: 10px">
                                </div>
                                <div v-if="isParticipantsVisible">
                                    <label>Количество участников: 142</label>
                                    <label>Количество групп: {{ countGroup }}</label>
                                    <button @click="addNewGroup">
                                        Добавить
                                    </button>
                                    <template v-for="(group,index) in groups" :key="index"
                                              v-if="showGroupBlock"
                                    >
                                        <div class="main__content--item">
                                            <div style="display: flex;justify-content: space-between;align-items: center;">
                                                <div class="group">
                                                    <img src="/js/assets/img/Vector.svg" alt="">
                                                    <h3>{{ group.name }}</h3>
                                                </div>
                                                <div class="icon">
                                                    <img src="/js/assets/img/plus.svg" alt="">
                                                    <img src="/js/assets/img/edit.svg" alt="">
                                                    <img src="/js/assets/img/delete.svg" alt="">
                                                </div>
                                            </div>
                                            <div class="templates-container__list">
                                                <table>
                                                    <thead>
                                                    <tr>
                                                        <th>№</th>
                                                        <th>Имя</th>
                                                        <th>Должность</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr v-for="template in tables" :key="template.id">
                                                        <td>{{ template.id }}</td>
                                                        <td>{{ template.name }}</td>
                                                        <td>{{ template.post }}</td>

                                                        <td >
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
                        </div>

                        <div class="main__footer">
                            <div class="main__footer__checkboxes">
                                <div class="checkbox">
                                    <input type="checkbox" name="шаблон" id="">
                                    <label for="vehicle3"> Шаблон</label>

                                </div>
                                <div class="checkbox">
                                    <input type="checkbox" name="Черновик" id="">
                                    <label for="vehicle3"> Черновик</label>

                                </div>
                                <div class="checkbox">
                                    <input type="checkbox" name="Запланированные" id="">
                                    <label for="vehicle3"> Создать собрание</label>
                                </div>
                            </div>
                            <button>
                                Сохранить
                            </button>
                        </div>
                    </div>
                </div>
            </slot>
        </div>
    </MainLayout>
</template>

<script setup>
import DefaultHeader from "../../../components/blocks/DefaultHeader.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";

const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});

import {ref} from 'vue';

// вскрытие и раскрытие
const isFormVisible = ref(true)
const isParticipantsVisible = ref(true)

const toggleForm = () => {
    isFormVisible.value = !isFormVisible.value
}
const toggleParticipants = () => {
    isParticipantsVisible.value = !isParticipantsVisible.value
}


//inputs
const inputs = ref([
    {id: 'name', label: 'Наименование', type: 'text', value: '', isVisible: true},
    {id: 'location', label: 'Место', type: 'text', value: '', isVisible: true},
    {id: 'time', label: 'Время', type: 'time', value: '', isVisible: true},
    {id: 'date', label: 'Дата', type: 'date', value: '', isVisible: true},
]);

const hideInputAndShowText = (input) => {
    input.isVisible = false;
};

const showInputAgain = (input) => {
    input.isVisible = true;
};

//новая группа
let countGroup = ref(0);
const showGroupBlock = ref(false);
const groups = ref([]);

const addNewGroup = () => {
    showGroupBlock.value = true;
    groups.value.push({name: `Группа ${groups.value.length + 1}`});

    countGroup.value++;
};

const tables = ref([
    {id: 1, name: 'Смирнов Фёдор Никитич', post: 'Руководитель Администрации Раиса Республики Алтынстан'},
    {id: 2, name: 'Смирнов Фёдор Никитич', post: 'Руководитель Администрации Раиса Республики Алтынстан'}
]);
</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.block--conteiner {
    height: 85vh;
}

.main {
    height: 100%;
    display: grid;
    grid-template-columns: 20% 79%;
    gap: 15px;
    margin-top: 20px;
}

aside {
    border: solid 1px #dddddd;
    border-radius: 5px;
    text-underline-offset: 4px;

}

.main__content {
    border: solid 1px #dddddd;
    border-radius: 5px;
    position: relative;
}

.main__content--basic {
    padding-left: 20px;


}

.main__content--basicHeader {
    display: flex;
    width: fit-content
}

.main__content--participants {
    padding-left: 20px;

    label {
        margin-left: 20px; //调整 отступ в соответствии с вашими потребностями
    }

    button {
        margin-left: 20px; //调整 отступ в соответствии с вашими потребностями
    }

    label:first-child {
        margin-left: 0; // или调整 отступ в соответствии с вашими потребностями
    }
}

.main__footer {
    position: absolute;
    bottom: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    border-top: solid 1px #dddddd;

    button {
        margin: 10px 20px;
    }
}

.main__footer__checkboxes {
    display: flex;
    gap: 10px;
    margin-left: 20px;

    .checkbox {
        margin-right: 10px;
    }
}


h1 {
    position: relative;
    padding-left: 20px;

    &::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -10px;
        border-bottom: 1px solid black;
    }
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

.main__content--container {
    overflow-y: auto;
    max-height: 700px;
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
}

.icon {
    display: flex;
    gap: 30px;
}

.templates-container__list {
    width: 100%;
    margin-top: 40px;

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
        th , td{
            text-align: left;
        }
    }
}



</style>
