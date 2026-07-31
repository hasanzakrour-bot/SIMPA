import axios from 'axios'
import * as SecureStore from 'expo-secure-store'
export const TOKEN_KEY='simpa_mobile_token'
export const api=axios.create({baseURL:process.env.EXPO_PUBLIC_API_URL||'http://10.0.2.2:8080/api/v1',headers:{Accept:'application/json'},timeout:30000})
api.interceptors.request.use(async config=>{const token=await SecureStore.getItemAsync(TOKEN_KEY);if(token)config.headers.Authorization=`Bearer ${token}`;config.headers['Accept-Language']='ar';return config})
export const unwrap=<T,>(response:any):T=>response.data?.data??response.data
