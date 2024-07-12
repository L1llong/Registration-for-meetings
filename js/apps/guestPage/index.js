import { createApp } from "vue";
import GuestListPage from "./views/GuestListPage.vue";

window.mountGuestPage = (selector, props) => {
    createApp(GuestListPage, props).mount(selector);
};
