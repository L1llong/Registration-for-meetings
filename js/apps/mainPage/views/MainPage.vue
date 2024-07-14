<template>
    <MainLayout>
        <div class="createMeeting">
            <div class="createMeeting__container">
                <aside>
                    <h1>Шаблоны</h1>
                </aside>
                <div class="createMeeting__content">
                    <h1>Создание собрания</h1>
                    <div>
                        <BasicInfo/>
                        <Participants/>
                    </div>
                    <div class="createMeeting__footer">
                        <div class="footer__checkboxes">
                            <div>
                                <input type="checkbox" name="шаблон" id="">
                                <label for="vehicle3"> Шаблон</label>
                            </div>
                            <div>
                                <input type="checkbox" name="Черновик" id="">
                                <label for="vehicle3"> Черновик</label>
                            </div>
                            <div>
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
        </div>
    </MainLayout>
</template>

<script setup>
import BasicInfo from "../../../components/forms/BasicInfo.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import Participants from "../../../components/forms/Participants.vue";

const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});


</script>

<style lang="scss">
@import "../../../assets/styles/reset.css";

.createMeeting {
    height: 80vh;
}

.createMeeting__container {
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

.createMeeting__content {
    border: solid 1px #dddddd;
    border-radius: 5px;
    position: relative;
    min-height: 80vh;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
}


h1 {
    position: relative;
    padding-left: 20px;

    h1::after {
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
