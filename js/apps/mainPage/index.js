import { createApp } from "vue";
import MainPage from "./views/MainPage.vue";

window.mountMainPage = (selector, props,emit) => {
    createApp(MainPage, props,emit).mount(selector);
};
