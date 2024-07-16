<template>
    <MainLayout>
        <DefaultForm>
            <div class="login-container">
                <form
                    action="/login"
                    method="post"
                    @submit="onSubmit"
                >
                    <h1>Вход</h1>

                    <label for="login"><b>Логин</b></label>
                    <input type="text" placeholder="Введите логин" name="_username" id="login" required>

                    <label for="psw"><b>Пароль</b></label>
                    <input type="password" placeholder="Введите пароль" name="_password" id="psw" required>

                    <button type="submit" class="register-btn">Войти</button>
                </form>
            </div>
        </DefaultForm>
    </MainLayout>
</template>

<script setup>

import MainLayout from "../../../components/blocks/MainLayout.vue";
import DefaultForm from "../../../components/forms/DefaultForm.vue";
import UserApi from "../../../shared/api/userApi";
const onSubmit = async (event) => {
    const form = event.target;
    const formData = new FormData(form);
    UserApi.login(formData)
        .catch(error => {
            alert("Не удалось войти");
        })
};
</script>

<style scoped lang="scss">
div.login-container {
    display: flex;
    justify-content: center;
}
</style>
