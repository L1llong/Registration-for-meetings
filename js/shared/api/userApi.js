import AxiosWrapper from "./AxiosWrapper";

export default class UserApi extends AxiosWrapper {
    static register(data) {
        const url = `/register`;
        return this.post(url, {data});
    }

    static login(data) {
        const url = '<url>';
        return this.post(url, {data});
    }
}
