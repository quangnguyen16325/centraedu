import { axios } from "../config";
import queryString from 'query-string';

const getAllLopHoc = (filter) => {
    const route = `/admin/DM_LopHoc/api?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

export {
    getAllLopHoc
}