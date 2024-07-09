import { createApp } from "vue";
import CreateMeetingPagePage from "./views/CreateMeetingPage.vue";

window.mountMainPage = (selector, props) => {
    createApp(CreateMeetingPage, props).mount(selector);
};
