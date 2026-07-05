<script setup>
import Login from '../components/Login.vue'
import Navbar from '../components/Navbar.vue'
</script>

<template>
  <div class="login-page">
    <Navbar />
    <Login />
  </div>
</template>

<style>
.login-page {
  background-color: antiquewhite;
  min-height: 100vh;
}
</style>
