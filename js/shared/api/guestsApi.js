import AxiosWrapper from "./AxiosWrapper";

export default class GuestsApi extends AxiosWrapper {
    static createGuest(data) {
        const url = `/guestlist/newguest`;
        console.log(data)
        return this.post(url, data);
    }

    static getRefactorGuest(id) {
        const url = `/guestlist/edit_${id}`;
        return this.get(url, {});
    }
}
