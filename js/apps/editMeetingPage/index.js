import { createApp } from "vue";
import EditMeetingPage from "./views/EditMeetingPage.vue";

window.mountEditMeetingPage = (selector, props) => {
    createApp(EditMeetingPage, props).mount(selector);
};
