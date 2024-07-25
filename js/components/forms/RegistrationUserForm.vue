<template>
    <div class="registration-user-form">
        <ErrorModal
            :message="errorModalMessage"
            v-show="errorModalIsOpen"
            @cancel="errorModalIsOpen = false"
        />
        <SuccessModal
            v-show="successModalIsOpen"
            @cancel="successModalIsOpen = false"
        />
        <h2>
            Регистрация нового пользователя
        </h2>
        <DefaultForm>
            <div class="register-container">
                <div>
                    <h2>Регистрация</h2>

                    <label for="login"><b>Логин</b></label>
                    <input type="text" placeholder="Введите логин" name="login" id="login" v-model="login" required>

                    <label for="username"><b>Имя</b></label>
                    <input type="text" placeholder="Введите имя" name="username" id="username" v-model="username" required>

                    <label for="password"><b>Пароль</b></label>
                    <input type="password" placeholder="Введите пароль" name="password" id="password" v-model="password" required>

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
    </div>
</template>

<script setup>
import MainLayout from "../blocks/MainLayout.vue";
import DefaultForm from "./DefaultForm.vue";
import UserApi from "../../shared/api/userApi";
import {ref} from "vue";
import ErrorModal from "../blocks/ErrorModal.vue";
import SuccessModal from "../blocks/SuccessModal.vue";

const login = ref();
const password = ref();
const username = ref();

const successModalIsOpen = ref(false);
const errorModalIsOpen = ref(false);
const errorModalMessage = ref('');
const emit= defineEmits(['newUser'])
const onSubmit = async () => {
    const data = {
        'login': login.value,
        'password': password.value,
        'username': username.value,
    };
    console.log(data)
    UserApi.register(data)
        .then(response => {
            successModalIsOpen.value = true;
            emit('newUser',data)
            console.log("Регистрация успешна:", response);
        }).catch(error => {
            if (error.response.status === 400) {
                errorModalMessage.value = 'Пользователь с таким логином уже существует';
                errorModalIsOpen.value = true;
            }
            console.log("Ошибка:", error);
    })
    login.value='';
    password.value='';
    username.value='';
};
</script>

<style scoped lang="scss">
div.register-container {
    display: flex;
    justify-content: center;
}
.register-container div{
    width: 350px;
}
.registration-user-form{
h2{
    text-align: center;
    margin-bottom: 40px;
}
}
</style>
