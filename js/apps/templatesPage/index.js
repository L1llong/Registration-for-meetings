import { createApp } from "vue";
import TemplatesPage from "./views/TemplatesPage.vue";

window.mountTemplatesPage = (selector, props) => {
    createApp(TemplatesPage, props).mount(selector);
};
