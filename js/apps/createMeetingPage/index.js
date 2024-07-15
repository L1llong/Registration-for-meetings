import { createApp } from "vue";
import CreateMeetingPage from "./views/CreateMeetingPage.vue";

window.mountCreateMeetingPage = (selector, props) => {
    createApp(CreateMeetingPage, props).mount(selector);
};
