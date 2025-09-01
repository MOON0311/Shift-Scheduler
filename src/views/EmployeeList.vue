<template>
  <div class="container mt-5">
    <h2 class="mb-4">Employee List</h2>

    <div v-if="!isManager" class="alert alert-danger">
      Access denied. Only managers can view this page.
    </div>

    <div v-else>
      <table class="table table-bordered table-hover">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Salary Rate ($/hr)</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(emp, index) in employees" :key="emp.id">
            <td>{{ index + 1 }}</td>
            <td>{{ emp.firstName }} {{ emp.lastName }}</td>
            <td>{{ emp.username }}</td>
            <td>{{ emp.email }}</td>
            <td>{{ emp.phone }}</td>
            <td>{{ emp.salaryRate }}</td>
          </tr>
        </tbody>
      </table>

      <div v-if="employees.length === 0" class="alert alert-info">
        No employees found.
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'EmployeeList',
  data() {
    return {
      employees: []
    };
  },
  computed: {
    isManager() {
      const user = JSON.parse(localStorage.getItem('user'));
      return user && user.role === 'manager';
    }
  },
  created() {
    if (this.isManager) {
      this.fetchEmployees();
    }
  },
  methods: {
    async fetchEmployees() {
      try {
        const response = await axios.get('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/get_employees.php');
        this.employees = response.data;
      } catch (error) {
        console.error('Failed to fetch employees:', error);
        this.employees = [];
      }
    }
  }
};
</script>
