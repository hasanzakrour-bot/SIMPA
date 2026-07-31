import { StyleSheet, Text, View } from 'react-native'
import { Card, Screen } from '../../src/components/Screen'
import { useAuth } from '../../src/context/AuthContext'
import { theme } from '../../src/theme'
export default function Overview(){const{user}=useAuth();return <Screen title={`مرحباً ${user?.name||''}`} subtitle="نظرة سريعة على نشاط حسابك اليوم."><View style={s.metrics}><Metric label="الإشعارات" value="—"/><Metric label="الصفقات" value="—"/></View><Card><Text style={s.title}>الخطوة التالية</Text><Text style={s.copy}>{user?.roles?.includes('investor')?'راجع معايير الاستثمار وأعد احتساب المشاريع المتوافقة.':'أكمل تفاصيل المشروع وارفع العرض الاستثماري ودراسة الجدوى.'}</Text></Card></Screen>}
function Metric({label,value}:{label:string;value:string}){return <Card><Text style={s.label}>{label}</Text><Text style={s.value}>{value}</Text></Card>}
const s=StyleSheet.create({metrics:{flexDirection:'row',gap:10},label:{color:theme.muted},value:{fontSize:28,fontWeight:'800',color:theme.ink},title:{fontSize:18,fontWeight:'800',color:theme.ink,textAlign:'left'},copy:{color:theme.muted,lineHeight:22,textAlign:'left'}})
