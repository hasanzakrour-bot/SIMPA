import { useEffect, useState } from 'react'
import { ActivityIndicator, StyleSheet, Text, View } from 'react-native'
import { Card, Screen } from '../../src/components/Screen'
import { api, unwrap } from '../../src/lib/api'
import { theme } from '../../src/theme'
export default function Deals(){const[rows,setRows]=useState<any[]>([]),[loading,setLoading]=useState(true);useEffect(()=>{api.get('/deals').then(r=>{const x:any=unwrap(r);setRows(Array.isArray(x)?x:x?.data||[])}).finally(()=>setLoading(false))},[]);return <Screen title="الصفقات" subtitle="الحالة الحالية والقيمة والملكية المتفق عليها.">{loading?<ActivityIndicator/>:rows.map(d=><Card key={d.id}><View style={s.head}><Text style={s.title}>{d.project?.name_ar||`صفقة #${d.id}`}</Text><Text style={s.status}>{d.status}</Text></View><Text style={s.copy}>{d.agreed_amount} {d.currency} · {d.agreed_equity_percentage}%</Text></Card>)}</Screen>}
const s=StyleSheet.create({head:{flexDirection:'row',justifyContent:'space-between'},title:{fontWeight:'800',fontSize:17,color:theme.ink},status:{color:theme.brand,fontWeight:'700'},copy:{color:theme.muted}})
