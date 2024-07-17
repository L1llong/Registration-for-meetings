import AxiosWrapper from "./AxiosWrapper";

export default class TemplatesApi extends AxiosWrapper {
    static deleteTemplate(id) {
        const url = `/delete_meeting_${id}`;
        return this.post(url, {});
    }

    static getTemplateDetails(id) {
        const url = `/new_meeting/get_templ_${id}`;
        return this.get(url, {});
    }
}
