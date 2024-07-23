import AxiosWrapper from "./AxiosWrapper";

export default class MarkApi extends AxiosWrapper {
    static doSmth(data) {
        const url = '/';
        return this.post(url, data);
    }
}
