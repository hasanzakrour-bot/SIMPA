import { useEffect, useState } from 'react'
import { ActivityIndicator, StyleSheet, Text } from 'react-native'
import { Card, Screen } from '../../src/components/Screen'
import { api, unwrap } from '../../src/lib/api'
import { theme } from '../../src/theme'
export default function Support(){const[rows,setRows]=useState<any[]>([]),[loading,setLoading]=useState(true);useEffect(()=>{api.get('/support/tickets').then(r=>{const x:any=unwrap(r);setRows(Array.isArray(x)?x:x?.data||[])}).finally(()=>setLoading(false))},[]);return <Screen title="الدعم" subtitle="تابع طلباتك ورسائل فريق المنصة.">{loading?<ActivityIndicator/>:rows.map(t=><Card key={t.id}><Text style={s.ref}>{t.reference}</Text><Text style={s.title}>{t.subject}</Text><Text style={s.status}>{t.status} · {t.priority}</Text></Card>)}</Screen>}
const s=StyleSheet.create({ref:{color:theme.brand,fontSize:11,fontWeight:'800'},title:{color:theme.ink,fontSize:16,fontWeight:'800',textAlign:'left'},status:{color:theme.muted,textAlign:'left'}})
