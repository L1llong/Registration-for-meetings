import AxiosWrapper from "./AxiosWrapper";

export default class GuestsApi extends AxiosWrapper {
    static createGuest(data) {
        const url = `/guestlist/newguest`;
        return this.post(url, data);
    }
    static refactorGuest(id,data) {
        const url = `/guestlist/edit_${id}`;
        return this.post(url, data);
    }


    static getRefactorGuest(id) {
        const url = `/guestlist/edit_${id}`;
        return this.get(url, {});
    }
}
