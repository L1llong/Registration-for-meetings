import { createApp } from "vue";
import AdminPage from "./views/AdminPage.vue";

window.mountAdminPage = (selector, props) => {
    createApp(AdminPage, props).mount(selector);
};
