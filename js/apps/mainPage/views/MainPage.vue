<template>
    <MainLayout>
        <div class="block--conteiner">
            <div class="main">
                <aside>
                    <h1>Шаблоны</h1>
                </aside>
                <div class="main__content">
                    <h1>Создание собрания</h1>
                    <div class="main__content--container">
                        <BasicInfoForm/>
                        <ParticipantsList/>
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
                        <button >
                            Сохранить
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import BasicInfoForm from "../../../components/forms/BasicInfoForm.vue";
import MainLayout from "../../../components/blocks/MainLayout.vue";
import ParticipantsList from "../../../components/forms/ParticipantsList.vue";

const props = defineProps({
    username: {
        type: String,
        default: () => 'Пользователь'
    }
});


</script>

<style lang="scss">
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


img {
    cursor: pointer;
}


</style>
