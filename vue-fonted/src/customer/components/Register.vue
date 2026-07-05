<template>
  <div class="container">
    <div class="row justify-content-center align-items-center vh-100">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body">
            <form action="#" @submit.prevent="registerUser">
              <div class="form-group mt-3">
                <label for="email">Name</label>
                <input
                  type="text"
                  name="name"
                  v-model="formdata.name"
                  id="name"
                  placeholder="Name"
                  class="form-control"
                  autocomplete="off"
                />
                <span class="text-danger small" v-if="errors.name">{{ errors.name }}</span>
              </div>
              <div class="form-group mt-3">
                <label for="email">Email</label>
                <input
                  type="text"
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
                  Register
                </button>
              </div>
              <p class="text-center link small text-muted mt-3"><a href="/">Already Register</a></p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { reactive, ref } from 'vue'
import API from '@/services/customer/APIService'
import { useRouter } from 'vue-router'

const router = useRouter()
const formdata = reactive({
  name: '',
  email: '',
  password: '',
})

const errors = ref({})

const validateEmail = (email) => {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
  return emailRegex.test(email)
}

const registerUser = async () => {
  if (formdata.name.trim() === '') {
    errors.value.name = 'Please enter your name.'
  }
  if (formdata.email.trim() === '') {
    errors.value.email = 'Please enter your eamil.'
  } else if (!validateEmail(formdata.email)) {
    errors.value.email = 'Please enetr valid email.'
  }

  if (formdata.password.trim() === '') {
    errors.value.password = 'Please enter password.'
  } else if (formdata.password.length < 6) {
    errors.value.password = 'Password must be 6 character.'
  }

  if (Object.keys(errors.value).length === 0) {
    try {
      const response = await API.post('register', formdata)
      localStorage.setItem('Bearer_token', response.data.access_token)
      router.push('/home')
    } catch (error) {
      if (error.response && !error.response.data.status) {
        if (error.response.data.errors['name']) {
          errors.value.name = error.response.data.errors['name'][0]
        }

        if (error.response.data.errors['email']) {
          errors.value.email = error.response.data.errors['email'][0]
        }

        if (error.response.data.errors['password']) {
          errors.value.password = error.response.data.errors['password'][0]
        }
      }
    }
  }
}

// const handleSubmit = async () => {
//     const resp = await fetch('http://127.0.0.1:8000/api/login', {
//         method: 'POST',
//         headers: {
//             'Content-type': 'application/json',
//             'Accept': 'application/json',
//         },
//         body: JSON.stringify(formdata)
//     });
//     if (!resp.ok) {
//         throw new Error('Login Failed!');
//     }
//     const data = await resp.json();
//     localStorage.setItem('Bearer_token', data.access_token);
// }
</script>
