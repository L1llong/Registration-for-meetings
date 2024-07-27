<template>
    <MainLayout>
        <ErrorModal
            v-show="errorModalIsOpen"
            :message="errorModalMessage"
            @cancel="errorModalIsOpen = false"
        />
        <SuccessModal
            v-show="successModalIsOpen"
            @cancel="successModalIsOpen = false"
        />
        <DefaultForm>
            <div class="register-container">
                <div>
                    <h1>
                        Регистрация
                    </h1>
                    <label for="login">
                        <b>
                            Логин
                        </b>
                    </label>
                    <input
                        v-model="login"
                        type="text"
                        placeholder="Введите логин"
                        name="login"
                        id="login"
                        required
                    >
                    <label for="password">
                        <b>
                            Пароль
                        </b>
                    </label>
                    <input
                        v-model="password"
                        type="password"
                        placeholder="Введите пароль"
                        name="password"
                        id="password"
                        required
                    >
                    <label for="username">
                        <b>
                            Имя
                        </b>
                    </label>
                    <input
                        v-model="username"
                        type="text"
                        placeholder="Введите имя"
                        name="username"
                        id="username"
                        required
                    >

                    <button
                        type="submit"
                        class="register-btn"
                        @click="onSubmit"
                    >
                        Зарегистрировать
                    </button>
                </div>
            </div>
        </DefaultForm>
    </MainLayout>
</template>

<script setup>
import MainLayout from "../../../components/blocks/MainLayout.vue";
import DefaultForm from "../../../components/forms/DefaultForm.vue";
import UserApi from "../../../shared/api/userApi";
import {ref} from "vue";
import ErrorModal from "../../../components/blocks/ErrorModal.vue";
import SuccessModal from "../../../components/blocks/SuccessModal.vue";

const login = ref();
const password = ref();
const username = ref();

const successModalIsOpen = ref(false);
const errorModalIsOpen = ref(false);
const errorModalMessage = ref('');

const onSubmit = async () => {
    const data = {
        'login': login.value,
        'password': password.value,
        'username': username.value,
    };
    UserApi.register(data)
        .then(response => {
            successModalIsOpen.value = true;
            console.log("Регистрация успешна:", response);
        }).catch(error => {
        if (error.response.status === 400) {
            errorModalMessage.value = 'Пользователь с таким логином уже существует';
            errorModalIsOpen.value = true;
        }
        console.log("Ошибка:", error);
    })
};
</script>

<style scoped lang="scss">
div.register-container {
    display: flex;
    justify-content: center;
}
</style>
