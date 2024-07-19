import { createApp } from "vue";
import markParticipants from "./views/markParticipants.vue";

window.mountMarkParticipants = (selector, props) => {
    createApp(markParticipants, props).mount(selector);
};
