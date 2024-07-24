import AxiosWrapper from "./AxiosWrapper";
import axios from "axios";

export default class UserApi extends AxiosWrapper {
    static register(data) {
        const url = '/register';
        return this.post(url, data);
    }

    static login(data) {
        const url = '/login';
        return this.post(url, data);
    }
    static deleteUser(id) {
        const url = `/admin/delete/${id}`;
        return axios.delete(url);
    }
    static refactorUser(id,data) {
        const url = `/admin/edit/${id}`;
        return this.post(url, data);
    }

}
