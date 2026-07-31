import * as SecureStore from 'expo-secure-store'
import { createContext, PropsWithChildren, useContext, useEffect, useMemo, useState } from 'react'
import { api, TOKEN_KEY, unwrap } from '../lib/api'
type User={id:number;name:string;email:string;roles:string[];permissions:string[]}
type AuthValue={user:User|null;loading:boolean;login:(email:string,password:string)=>Promise<void>;logout:()=>Promise<void>}
const AuthContext=createContext<AuthValue|null>(null)
export function AuthProvider({children}:PropsWithChildren){const[user,setUser]=useState<User|null>(null),[loading,setLoading]=useState(true);useEffect(()=>{(async()=>{try{if(await SecureStore.getItemAsync(TOKEN_KEY))setUser(unwrap(await api.get('/auth/me')))}catch{await SecureStore.deleteItemAsync(TOKEN_KEY)}finally{setLoading(false)}})()},[]);const login=async(email:string,password:string)=>{const session:any=unwrap(await api.post('/auth/login',{email,password,device_name:'simpa-mobile'}));await SecureStore.setItemAsync(TOKEN_KEY,session.access_token);setUser(session.user)};const logout=async()=>{try{await api.post('/auth/logout')}finally{await SecureStore.deleteItemAsync(TOKEN_KEY);setUser(null)}};const value=useMemo(()=>({user,loading,login,logout}),[user,loading]);return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>}
export function useAuth(){const value=useContext(AuthContext);if(!value)throw new Error('useAuth outside provider');return value}
