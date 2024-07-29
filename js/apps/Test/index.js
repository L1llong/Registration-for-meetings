import { createApp } from "vue";
import test from "./views/test.vue";

window.mountTest = (selector, props) => {
    createApp(test, props).mount(selector);
};
