import { defineStore } from 'pinia'
import { ref } from 'vue'
import API from '@/services/customer/APIService'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)
  const isLogin = ref(false)

  const login = async (formdata) => {
    try {
      const { loginResp } = await API.post('/login', formdata)
      isLogin.value = true
      user.value = loginResp
      return true
    } catch (error) {
      return false
    }
  }

  /**
     * 
     * // With destructuring — clean, direct
        const { data } = await API.get('/me');
        user.value = data;                 // direct
        console.log(data.name);            // "John"

        // You can also grab other fields at the same time
        const { data, status } = await API.get('/me');
        console.log(status); // 200
        console.log(data);   // { id: 1, name: "John" }
     * 
     */

  const checkAuth = async () => {
    try {
      // Cookie is attached automatically by browser
      const { data } = await API.get('customer')
      user.value = data
      isLogin.value = true
      return true
    } catch {
      // 401 = cookie expired or invalid
      user.value = null
      isLogin.value = false
      return false
    }
  }

  const logout = async () => {
    try {
      await API.post('logout')
    } finally {
      user.value = null
      isLogin.value = false
    }
  }

  return {
    user,
    isLogin,
    checkAuth,
    login,
    logout,
  }
})
