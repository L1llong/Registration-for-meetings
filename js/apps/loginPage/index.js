import { createApp } from "vue";
import LoginPage from "./views/LoginPage.vue";

window.mountLoginPage = (selector, props) => {
    createApp(LoginPage, props).mount(selector);
};
