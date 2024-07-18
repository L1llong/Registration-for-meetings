import AxiosWrapper from "./AxiosWrapper";

export default class GuestsApi extends AxiosWrapper {
    static createGuest(guestObject) {
        const url = `/new_guest`;
        return this.post(url, {guestObject});
    }

    static fetchTemplates() {
        const url = '<url>';
        return this.get(url, {});
    }
}
