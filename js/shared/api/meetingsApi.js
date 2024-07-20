import AxiosWrapper from "./AxiosWrapper";

export default class MeetingsApi extends AxiosWrapper {
    static deleteMeeting(id) {
        const url = `/delete_meeting_${id}`;
        return this.post(url, {});
    }

    static getTemplateDetails(id) {
        const url = `/new_meeting/get_templ_${id}`;
        return this.get(url, {});
    }

    static sendBasicInfo(info) {
        const url = '/new_meeting';
        return this.post(url, info);
    }

    static saveMeeting(details) {
        const url = '/new_meeting/add_work_groups';
        return this.post(url, details);
    }

    static deleteAllMeetings(meetingsArrayId) {
        const url = `/delete_meetings`;
        return this.post(url, {meetingsArrayId});
    }
    static recoverAllMeetings(meetingsArrayId) {
        const url = `/recover_meetings`;
        return this.post(url, {meetingsArrayId});
    }

    static editMeeting(id, details) {
        const url = `/edit_meeting_${id}`;
        return this.post(url, details);
    }

    static fetchTemplates() {
        const url = '<url>';
        return this.get(url, {});
    }
}
