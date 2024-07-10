<template>
    <MainLayout>

        <div class="block">
            <slot>
                <div class="main">
                    <aside>
                        <h1>Шаблоны</h1>
                    </aside>
                    <div class="main__content">
                        <h1>Создание собрания</h1>

                        <div class="main__content--basic">
                            <h2>Основная информация</h2>
                        </div>

                        <div class="main__footer">
                            <div class="main__footer__checkboxes">
                                <input type="checkbox" name="шаблон" id="">
                                <label for="vehicle3"> Шаблон</label>
                                <input type="checkbox" name="Черновик" id="">
                                <label for="vehicle3"> Черновик</label>
                                <input type="checkbox" name="Запланированные" id="">
                                <label for="vehicle3"> Создать собрание</label>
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

</script>

<style lang="scss" scoped>
@import "../../../assets/styles/reset.css";

.block {
    height: 85vh;

}

.main {
    height: 100%;
    display: grid;
    grid-template-columns: 20% 75%;
    gap: 15px;
    margin: 10px 20px 0 20px;

    aside {
        border: solid 1px #dddddd;
        border-radius: 5px;
        text-underline-offset: 4px;

    }

    .main__content {
        border: solid 1px #dddddd;
        border-radius: 5px;
        position: relative;

        .main__content--basic{
            padding-left: 20px;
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
                color: white;
                background-color: #6C11C9;
                border: none;
                border-radius: 10px;
                padding: 10px 20px;
                font-size: 20px;
                margin: 10px 20px;
            }

            .main__footer__checkboxes {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 10px;
                margin-left: 20px;
            }
        }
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

</style>
