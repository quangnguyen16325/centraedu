import { axios } from "../config";
import queryString from 'query-string';

const getLop = (filter) => {
    const route = `/chunhiem/diem-ren-luyen/api/lop?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const getSVLop = (filter) => {
    const route = `/chunhiem/diem-ren-luyen/api?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const getGVDanhGiaSv = (idSv, filter) => {
    const route = `/chunhiem/diem-ren-luyen/api/sinh-vien/${idSv}?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const putGVDuyet = (idSv, payload) => {
    const route = `/chunhiem/diem-ren-luyen/api/duyet/${idSv}`;
    return axios.put(route, payload);
}

const putGVNhanXet = (idSv, payload) => {
    const route = `/chunhiem/diem-ren-luyen/api/nhan-xet/${idSv}`;
    return axios.put(route, payload);
}

const getKhoa = (filter) => {
    const route = `/chunhiem/diem-ren-luyen/api/all-khoa?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const getDotDanhGia = (filter) => {
    const route = `/chunhiem/diem-ren-luyen/api/dot-danh-gia?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

const getDiemTH = (filter) => {
    const route = `/chunhiem/diem-ren-luyen/api/khoa?${queryString.stringify(filter, { skipNull: true, skipEmptyString: true })}`;
    return axios.get(route);
}

export {
    getLop,
    getSVLop,
    getGVDanhGiaSv,
    putGVDuyet,
    putGVNhanXet,
    getKhoa,
    getDiemTH,
    getDotDanhGia
}