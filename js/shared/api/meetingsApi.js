import AxiosWrapper from "./AxiosWrapper";

export default class MeetingsApi extends AxiosWrapper {
    static deleteMeeting(id) {
        const url = `/delete_meeting_${id}`;
        return this.post(url, {});
    }
    static deleteAllMeetings(meetingsArrayId) {
        const url = `/delete_meetings`;
        return this.post(url, {meetingsArrayId});
    }
    static recoverAllMeetings(meetingsArrayId) {
        const url = `/recover_meetings`;
        return this.post(url, {meetingsArrayId});
    }

    static fetchTemplates() {
        const url = '<url>';
        return this.get(url, {});
    }
}
