<template>
  <div class="container mt-5" style="max-width: 400px">
    <h2 class="mb-4">Login</h2>
    <form @submit.prevent="handleLogin">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input v-model="username" class="form-control" type="text" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input v-model="password" class="form-control" type="password" required />
      </div>
      <button class="btn btn-primary w-100" type="submit">Login</button>
    </form>
    <div v-if="errorMessage" class="alert alert-danger mt-3">{{ errorMessage }}</div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Login',
  data() {
    return {
      username: '',
      password: '',
      errorMessage: ''
    };
  },
  methods: {
    async handleLogin() {
      try {
        const response = await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/login.php', {
          username: this.username,
          password: this.password
        });

        if (response.data.status === 'success') {
          // Save user info in localStorage
          localStorage.setItem('user', JSON.stringify(response.data.user));
          this.$router.push(
            response.data.user.role === 'manager'
              ? '/managerDashboard'
              : '/employeeDashboard'
          );
        } else {
          this.errorMessage = response.data.message;
        }
      } catch (error) {
        this.errorMessage = 'Server error. Please try again later.';
        console.error(error);
      }
    }
  }
};
</script>
