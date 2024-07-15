<template>
    <MainLayout>
        <DefaultForm>
            <div class="register-container">
                <form
                    action="/register"
                    method="post"
                    @submit="onSubmit"
                >
                    <h1>Регистрация</h1>

                    <label for="login"><b>Логин</b></label>
                    <input type="text" placeholder="Введите логин" name="email" id="login" required>

                    <label for="psw"><b>Пароль</b></label>
                    <input type="password" placeholder="Введите пароль" name="psw" id="psw" required>

                    <label for="username"><b>Имя</b></label>
                    <input type="text" placeholder="Введите имя" name="username" id="username" required>

                    <button
                        type="submit"
                        class="register-btn"
                    >
                        Зарегистрировать
                    </button>
                </form>
            </div>
        </DefaultForm>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
import DefaultForm from "../../../components/forms/DefaultForm.vue";
import axios from 'axios';

const onSubmit = async (event) => {
    const form = event.target;
    const formData = new FormData(form);
};
</script>

<style scoped lang="scss">
div.register-container {
    display: flex;
    justify-content: center;
}
</style>
