import { router } from 'expo-router'
import { Pressable, StyleSheet, Text } from 'react-native'
import { Card, Screen } from '../../src/components/Screen'
import { useAuth } from '../../src/context/AuthContext'
import { theme } from '../../src/theme'
export default function Profile(){const{user,logout}=useAuth();return <Screen title="حسابي"><Card><Text style={s.name}>{user?.name}</Text><Text style={s.email}>{user?.email}</Text><Text style={s.role}>{user?.roles?.join(', ')}</Text></Card><Pressable style={s.button} onPress={async()=>{await logout();router.replace('/login')}}><Text style={s.buttonText}>تسجيل الخروج</Text></Pressable></Screen>}
const s=StyleSheet.create({name:{fontSize:20,fontWeight:'800',color:theme.ink,textAlign:'left'},email:{color:theme.muted,textAlign:'left'},role:{color:theme.brand,fontWeight:'700',textAlign:'left'},button:{padding:14,borderWidth:1,borderColor:theme.line,borderRadius:9,alignItems:'center',backgroundColor:'#fff'},buttonText:{color:theme.danger,fontWeight:'800'}})
