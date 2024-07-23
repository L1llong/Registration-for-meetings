import { createApp } from "vue";
import RegistrationPage from "./views/RegistrationPage.vue";

window.mountRegistrationPage = (selector, props) => {
    createApp(RegistrationPage, props).mount(selector);
};
