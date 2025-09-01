<template>
  <div class="container mt-5" style="max-width: 600px;">
    <h2 class="mb-4">Register New User</h2>

    <div v-if="!isManager" class="alert alert-danger">
      Access denied. Only managers can register new users.
    </div>

    <form v-else @submit.prevent="registerUser">
      <div class="mb-3">
        <label class="form-label">First Name</label>
        <input v-model="form.firstName" class="form-control" required pattern="[A-Za-z]+" />
      </div>
      <div class="mb-3">
        <label class="form-label">Last Name</label>
        <input v-model="form.lastName" class="form-control" required pattern="[A-Za-z]+" />
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input v-model="form.username" class="form-control" required minlength="3" />
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input v-model="form.email" class="form-control" type="email" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input v-model="form.phone" class="form-control" pattern="^04\d{8}$" maxlength="10" title="Phone number must start with 04 and be exactly 10 digits" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Salary Rate ($/hr)</label>
        <input
            v-model="form.salaryRate"
            type="number"
            min="0"
            step="0.01"
            class="form-control"
            required
        />
      </div>
      <div class="mb-3">
        <label class="form-label">Role</label>
        <select v-model="form.role" class="form-select" required>
          <option value="">-- Select Role --</option>
          <option value="worker">Worker</option>
          <option value="manager">Manager</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Register</button>
      <div v-if="errorMessage" class="alert alert-danger mt-3">{{ errorMessage }}</div>
      <div v-if="successMessage" class="alert alert-success mt-3">{{ successMessage }}</div>
    </form>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Register',
  data() {
    return {
      form: {
        firstName: '',
        lastName: '',
        username: '',
        email: '',
        phone: '',
        salaryRate: '',
        role: ''
      },
      errorMessage: '',
      successMessage: ''
    };
  },
  computed: {
    isManager() {
      const user = JSON.parse(localStorage.getItem('user'));
      return user && user.role === 'manager';
    }
  },
  methods: {
    async registerUser() {
      this.errorMessage = '';
      this.successMessage = '';

      if (this.form.password !== this.form.confirmPassword) {
        this.errorMessage = 'Passwords do not match.';
        return;
      }

      try {
        const response = await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/register.php', this.form);

        if (response.data.status === 'success') {
          this.successMessage = 'User registered successfully.';
          this.form = {
            firstName: '',
            lastName: '',
            username: '',
            password: '',
            confirmPassword: '',
            email: '',
            phone: '',
            salaryRate: '',
            role: ''
          };
        } else {
          this.errorMessage = response.data.message || 'Registration failed.';
        }
      } catch (err) {
        console.error(err);
        this.errorMessage = 'Server error occurred.';
      }
    }
  }
};
</script>

<style>
.form-label {
  display: block;
  text-align: left !important;
}
</style>