<template>
  <div class="container mt-3 pt-4" style="max-width: 700px;">
    <h2 class="mb-4">My Profile</h2>

    <form @submit.prevent="updateProfile">
      <div class="row mb-2 align-items-center" v-for="(label, field) in profileFields" :key="field">
        <label class="col-sm-3 col-form-label text-start">{{ label }} :</label>
        <div class="col-sm-5">
          <!-- View Mode -->
          <div v-if="!isEditing">
            <p class="form-control-plaintext text-start">{{ user[field] }}</p>
          </div>
          <!-- Edit Mode -->
          <div v-else>
            <input
              v-model="user[field]"
              :type="field === 'email' ? 'email' : 'text'"
              class="form-control"
              :readonly="readOnlyFields.includes(field)"
              :class="{ 'is-invalid': validationErrors[field] }"
            />
            <div class="invalid-feedback" v-if="validationErrors[field]">
              {{ validationErrors[field] }}
            </div>
          </div>
        </div>
      </div>

      <!-- Password Fields -->
      <div class="row mb-2 align-items-center" v-if="isEditing">
        <label class="col-sm-3 col-form-label text-start">Current Password :</label>
        <div class="col-sm-5">
          <input
            v-model="currentPassword"
            type="password"
            class="form-control"
            :class="{ 'is-invalid': validationErrors.currentPassword }"
          />
          <div class="invalid-feedback" v-if="validationErrors.currentPassword">
            {{ validationErrors.currentPassword }}
          </div>
        </div>
      </div>

      <div class="row mb-2 align-items-center" v-if="isEditing">
        <label class="col-sm-3 col-form-label text-start">New Password :</label>
        <div class="col-sm-5">
          <input
            v-model="newPassword"
            type="password"
            class="form-control"
            :class="{ 'is-invalid': validationErrors.newPassword }"
          />
          <div class="invalid-feedback" v-if="validationErrors.newPassword">
            {{ validationErrors.newPassword }}
          </div>
        </div>
      </div>

      <!-- Buttons -->
      <div class="row">
        <div class="col-sm-5 offset-sm-3">
          <div v-if="!isEditing">
            <button class="btn btn-primary" @click.prevent="isEditing = true">Edit</button>
          </div>
          <div v-else>
            <button type="submit" class="btn btn-success">Save</button>
            <button class="btn btn-secondary ms-2" @click.prevent="cancelEdit">Cancel</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Profile',
  data() {
    return {
      user: null,
      isEditing: false,
      currentPassword: '',
      newPassword: '',
      validationErrors: {},
      profileFields: {
        username: 'Username',
        firstName: 'First Name',
        lastName: 'Last Name',
        email: 'Email',
        phone: 'Phone',
        role: 'Role',
        salaryRate: 'Salary Rate'
      },
      readOnlyFields: ['username', 'role', 'salaryRate']
    };
  },
  created() {
    this.user = JSON.parse(localStorage.getItem('user'));
  },
  methods: {
    cancelEdit() {
      this.isEditing = false;
      this.user = JSON.parse(localStorage.getItem('user'));
      this.currentPassword = '';
      this.newPassword = '';
      this.validationErrors = {};
    },

    validateForm() {
      const errors = {};

      if (!/^[A-Za-z]+$/.test(this.user.firstName)) {
        errors.firstName = 'First name must contain only letters.';
      }

      if (!/^[A-Za-z]+$/.test(this.user.lastName)) {
        errors.lastName = 'Last name must contain only letters.';
      }

      if (!/^\S+@\S+\.\S+$/.test(this.user.email)) {
        errors.email = 'Email format is invalid.';
      }

      if (this.user.phone && !/^\d{10}$/.test(this.user.phone)) {
        errors.phone = 'Phone must be exactly 10 digits.';
      }

      // Password validation
      if (this.newPassword) {
        if (!this.currentPassword) {
          errors.currentPassword = 'Current password is required to change password.';
        }
        if (this.newPassword.length < 8) {
          errors.newPassword = 'New password must be at least 8 characters.';
        }
      }

      this.validationErrors = errors;
      return Object.keys(errors).length === 0;
    },

    async updateProfile() {
      if (!this.validateForm()) return;

      const payload = {
        ...this.user,
        currentPassword: this.currentPassword,
        newPassword: this.newPassword
      };

      try {
        const response = await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/update_profile.php', payload);

        if (response.data.status === 'success') {
          localStorage.setItem('user', JSON.stringify(this.user));
          this.isEditing = false;
          this.currentPassword = '';
          this.newPassword = '';
          alert('Profile updated successfully!');
        } else {
          alert(response.data.message || 'Failed to update profile.');
        }
      } catch (error) {
        console.error(error);
        alert('Server error occurred.');
      }
    }
  }
};
</script>
