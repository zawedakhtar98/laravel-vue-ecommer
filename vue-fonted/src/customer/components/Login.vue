<template>
  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body">
            <div class="small text-danger alert alert-danger" v-if="errors.error">
              {{ errors.error }}
            </div>
            <form action="#" @submit.prevent="handleSubmit">
              <div class="form-group mt-3">
                <label for="email">Email</label>
                <input
                  type="email"
                  name="email"
                  v-model="formdata.email"
                  id="email"
                  placeholder="Email"
                  class="form-control"
                  autocomplete="off"
                />
                <span class="text-danger small" v-if="errors.email">{{ errors.email }}</span>
              </div>
              <div class="form-group mt-3">
                <label for="password">Password</label>
                <input
                  type="password"
                  name="password"
                  v-model="formdata.password"
                  id="password"
                  placeholder="Password"
                  class="form-control"
                  autocomplete="off"
                />
                <span class="text-danger small" v-if="errors.password">{{ errors.password }}</span>
              </div>
              <div class="text-center align-items-center mt-3 d-flex">
                <button class="btn btn-info w-50 me-2" type="reset">
                  <i class="fa-solid fa-clock-rotate-left"></i>
                  Reset
                </button>
                <button class="btn btn-primary w-50 ms-2" type="submit">
                  <i class="fa fa-sign-in" aria-hidden="true"></i>
                  Login
                </button>
              </div>
              <p class="text-center mt-3 link small text-muted">
                <a href="/register">Dont have an Account</a>
              </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import API from '@/services/customer/APIService'
import { useAuthStore } from '@/customer/stores/auth'
const router = useRouter()

const formdata = reactive({
  email: '',
  password: '',
})
const auth = useAuthStore()
const errors = ref({})
const handleSubmit = async () => {
  // const resp = await fetch('http://127.0.0.1:8000/api/login', {
  //     method: 'POST',
  //     headers: {
  //         'Content-type': 'application/json',
  //         'Accept': 'application/json',
  //     },
  //     body: JSON.stringify(formdata)
  // });
  // if (!resp.ok) {
  //     throw new Error('Login Failed!');
  // }
  // const data = await resp.json();
  // localStorage.setItem('Bearer_token', data.access_token);

  try {
    const resp = await auth.login(formdata)
    if (resp) {
      router.push('/')
    }
  } catch (error) {
    const validationErrors = error.response?.data?.errors
    if (validationErrors?.email) {
      errors.value.email = validationErrors.email[0]
    }
    if (validationErrors?.password) {
      errors.value.password = validationErrors.password[0]
    }
    if (error.response.data.error) {
      errors.value.error = error.response.data.error
    }
  }
}
</script>
