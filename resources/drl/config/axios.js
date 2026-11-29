
import Axios from "axios";

const axios = Axios.create({
    baseURL: '/',
    responseType: 'json',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
    },
});

export {
    axios,
};