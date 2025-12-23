import axios from "axios";
import { fetchPostStruct } from "./fetch.js";

export const saveCompany = async (data = "") => {
  return await fetchPostStruct(`admin/administrations/company${data}`);
};

// export const updateCompany = async (id, data) => {
//     return new Promise((resolve, reject) => {
//         axios.put(`admin/administrations/company/${id}`, data).then(res => {
//             resolve(res);
//         }).catch((err) => reject(err))
//     })
// }

export const updateCompany = async (id, data) => {
  try {
    const response = await axios.put(
      `admin/administrations/company/${id}`,
      data,
    );
    return response;
  } catch (error) {
    throw error;
  }
};

export const getImage = async () => {
  const response = await axios.get("frontend/setting/logo/");
  return response.data;
};

export const uploadImage = async (image) => {
  try {
    let formData = new FormData();
    formData.append("image", image);
    const response = await axios.post(`frontend/setting/logo/`, formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
    return response;
  } catch (error) {
    throw error;
  }
};
