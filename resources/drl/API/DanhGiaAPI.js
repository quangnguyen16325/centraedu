import { axios } from "../config";
import queryString from 'query-string';

const getDanhGiaSV = (filter) => {
    const route = `/sv/danh-gia/api?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const postDanhGiaSV = (payload) => {
    const route = `/sv/danh-gia`;
    return axios.post(route, payload);
}

const getCBLDanhSachSV = (filter) => {
    const route = `/sv/canbolop-danh-gia/api?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const getCBLDanhGiaSv = (idSv, filter) => {
    const route = `/sv/canbolop-danh-gia/api/sinh-vien/${idSv}?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const postCBLDanhGiaSV = (idSv, payload) => {
    const route = `/sv/canbolop-danh-gia/api/sinh-vien/${idSv}`;
    return axios.post(route, payload);
}

const getDataExcel = (filter) => {
    const route = `/sv/canbolop-danh-gia/api/excel?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

// const createAdministrator = 
// const editAdministrator = (id, payload) => {
//     const route = `/core/admin/administrators/${admin_id}`;
//     return axios.put(route, payload);
// }
// const removeAdministrator = (admin_id) => {
//     const route = `/core/admin/administrators/${admin_id}`;
//     return axios.delete(route);
// }

export {
    getDanhGiaSV, 
    postDanhGiaSV,
    getCBLDanhSachSV,
    getCBLDanhGiaSv,
    postCBLDanhGiaSV,
	getDataExcel
}