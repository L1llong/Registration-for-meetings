<template>
    <div class="container">
        <DefaultForm>
            <div class="login-container">
                <div>
                    <h1>Вход</h1>

                    <label for="username"><b>Логин</b></label>
                    <input type="text" placeholder="Введите логин" name="_username" id="username" required>

                    <label for="password"><b>Пароль</b></label>
                    <input type="password" placeholder="Введите пароль" name="_password" id="password" required>

                    <button type="submit" class="login-btn">Войти</button>
                </div>
            </div>
        </DefaultForm>
    </div>
</template>

<script setup>

import MainLayout from "../../../components/blocks/MainLayout.vue";
import DefaultForm from "../../../components/forms/DefaultForm.vue";
import UserApi from "../../../shared/api/userApi";
const onSubmit = async (event) => {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    UserApi.login(formData)
        .then(response => {
            console.log(response);
        })
        .catch(error => {
            alert("Не удалось войти");
            console.log(error);
        })
};
</script>

<style scoped lang="scss">
@import "../../../assets/styles/scss/reset.scss";

.container {
    font-size: 16px;
    margin-left: 20px;
    margin-right: 20px;
    color: black;
    font-weight: bold;
}

input[type=text], input[type=password] {
    padding: 15px;
    margin: 5px 0 22px 0;
    font-weight: normal;
}

button[type=submit] {
    color: white;
    padding: 8px 28px;
    margin: 8px;
    font-weight: normal;
}

div.login-container {
    display: flex;
    justify-content: center;
}
</style>
