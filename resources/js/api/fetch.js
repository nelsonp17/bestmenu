import axios from "axios";

export const fetchGetStruct = async (url) => {
    const res = await axios.get(url);
    return res.data.data

    // return new Promise((resolve, reject) => {
    //     axios.get(url)
    //         .then((res) => {
    //             resolve(res.data.data)
    //         }).catch((err) => reject(err.data.data))
    // })
}


export const fetchPostStruct = async (url) => {
    const res = await axios.get(url);
    return res.data.data
}
