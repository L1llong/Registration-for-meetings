import AxiosWrapper from "./AxiosWrapper";

export default class TemplatesApi extends AxiosWrapper {
    static fetchTemplates() {
        return this.get('<url>', payload, config);
    }
}
