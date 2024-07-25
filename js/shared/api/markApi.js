import AxiosWrapper from "./AxiosWrapper";

export default class MarkApi extends AxiosWrapper {
    static markPresence(data, id) {
        const url = `/mark/${id}`;
        return this.post(url, data);
    }
}
