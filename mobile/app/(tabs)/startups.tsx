import { useEffect, useState } from 'react'
import { ActivityIndicator, RefreshControl, StyleSheet, Text, View } from 'react-native'
import { Card, Screen } from '../../src/components/Screen'
import { useAuth } from '../../src/context/AuthContext'
import { api, unwrap } from '../../src/lib/api'
import { theme } from '../../src/theme'
export default function Startups(){const{user}=useAuth(),[rows,setRows]=useState<any[]>([]),[loading,setLoading]=useState(true);const load=async()=>{setLoading(true);try{const endpoint=user?.roles?.includes('investor')?'/investor/matches':'/startups';const result:any=unwrap(await api.get(endpoint));setRows(Array.isArray(result)?result:result?.data||[])}finally{setLoading(false)}};useEffect(()=>{load()},[]);return <Screen title={user?.roles?.includes('investor')?'المشاريع المتوافقة':'مشاريعي'} subtitle="ملخص محسّن للاستخدام السريع من الهاتف.">{loading?<ActivityIndicator/>:rows.map((row:any)=><Card key={row.id}><View style={s.head}><Text style={s.title}>{row.project?.name_ar||row.name_ar||row.basic?.name_ar||'مشروع'}</Text><Text style={s.score}>{row.score?`${Math.round(row.score)}%`:row.status}</Text></View><Text style={s.copy}>{row.project?.stage||row.stage||row.short_description||'—'}</Text></Card>)}</Screen>}
const s=StyleSheet.create({head:{flexDirection:'row',justifyContent:'space-between',gap:12},title:{fontSize:17,fontWeight:'800',color:theme.ink,textAlign:'left',flex:1},score:{color:theme.brand,fontWeight:'800'},copy:{color:theme.muted,textAlign:'left'}})
