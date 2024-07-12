import { createApp } from "vue";
import GuestListPage from "./views/GuestPage.vue";

window.mountGuestPage = (selector, props) => {
    createApp(GuestListPage, props).mount(selector);
};
