import { createApp } from "vue";
import MainPage from "./views/MainPage.vue";

window.mountMainPage = (selector, props) => {
    createApp(MainPage, props).mount(selector);
};
