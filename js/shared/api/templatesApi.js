import AxiosWrapper from "./AxiosWrapper";

export default class TemplatesApi extends AxiosWrapper {
    static deleteTemplate(id) {
        const url = `/delete_meeting_${id}`;
        return this.post(url, {});
    }

    static fetchTemplates() {
        const url = '<url>';
        return this.get(url, {});
    }
}
