import axios from 'axios';

const axiosSettings = {};

export default class AxiosWrapper {
    static post(url, payload, config = {}) {
        return axios.post(url, payload, { ...axiosSettings, ...config });
    }

    static get(url, payload, config = {}) {
        return axios.get(url, { ...axiosSettings, ...config });
    }
}
