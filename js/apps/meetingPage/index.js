import { createApp } from "vue";
import MeetingPage from "./views/MeetingPage.vue";

window.mountMeetingPage = (selector, props) => {
    createApp(MeetingPage, props).mount(selector);
};
