<template>
    <div class="container">
        <ErrorModal
            v-show="errorModalIsOpen"
            :message="errorModalMessage"
            @cancel="errorModalIsOpen = false"
        />
        <DefaultForm>
            <div class="login-container">
                <div>
                    <h1>
                        Вход
                    </h1>
                    <label for="username">
                        <b>
                            Логин
                        </b>
                    </label>
                    <input
                        v-model="login"
                        type="text"
                        placeholder="Введите логин"
                        name="username"
                        id="username"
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
                    <button
                        type="submit"
                        class="login-btn"
                        @click="onSubmit"
                    >
                        Войти
                    </button>
                </div>
            </div>
        </DefaultForm>
    </div>
</template>

<script setup>
import {ref} from "vue";
import DefaultForm from "../../../components/forms/DefaultForm.vue";
import UserApi from "../../../shared/api/userApi";
import ErrorModal from "../../../components/blocks/ErrorModal.vue";

const login = ref();
const password = ref();

const errorModalIsOpen = ref(false);
const errorModalMessage = ref('');

const onSubmit = () => {
  const data = {
    'login': login.value,
    'password': password.value,
  };
  UserApi.login(data)
      .then(response => {
        if (response.data.status === 'error' && response.data.message === 'Invalid credentials') {
          errorModalMessage.value = 'Неправильный логин или пароль';
          errorModalIsOpen.value = true;
        } else if (response.data.status === 'success' && response.status === 201) {
          window.location.href = '/main_page';
        }
      }).catch(error => {
    errorModalMessage.value = 'Ошибка входа';
    errorModalIsOpen.value = true;
  })
};
</script>

<style scoped lang="scss">
@import "../../../assets/styles/scss/reset.scss";

@media (max-width: 1031px) {
  .login-container{
    font-size: xxx-large;

    div {
      width: 800px !important;
      height: 800px;
    }
  }

  input[type=text], input[type=password] {
    margin: 5px 0 70px 0 !important;
  }

  button[type=submit] {
    width: 50% !important;
  }
}

.container {
  font-size: 16px;
  margin-left: 20px;
  margin-right: 20px;
  color: black;
  font-weight: bold;
  font-family: sans-serif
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
