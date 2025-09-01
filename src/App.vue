<template>
  <div id="app">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand" href="#" @click.prevent="dashboard">Shift Scheduler</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <router-link to="/" class="nav-link">Home</router-link>
            </li>
            <li class="nav-item">
              <router-link to="/news" class="nav-link">News</router-link>
            </li>
            <li class="nav-item">
              <router-link to="/about" class="nav-link">About</router-link>
            </li>

            <li class="nav-item" v-if="currentUser?.role === 'manager'">
              <router-link to="/register" class="nav-link">Register</router-link>
            </li>

            <li class="nav-item" v-if="currentUser?.role === 'manager'">
              <router-link to="/employeeList" class="nav-link">Employees</router-link>
            </li>

            <!-- If NOT logged in -->
            <li class="nav-item" v-if="!currentUser">
              <router-link to="/login" class="nav-link">Login</router-link>
            </li>

            <!-- If logged in -->
            <li class="nav-item dropdown" v-else>
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                {{ currentUser.username }}
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <router-link to="/profile" class="dropdown-item">Profile</router-link>
                </li>
                <li>
                  <button @click="logout" class="dropdown-item">Logout</button>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container-fluid">
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  name: 'App',
  data() {
    return {
      currentUser: JSON.parse(localStorage.getItem('user'))
    };
  },
  methods: {
    logout() {
      localStorage.removeItem('user');
      this.currentUser = null;
      this.$router.push('/login');
    },
    dashboard() {
      const user = this.currentUser;
      if (!user) {
        this.$router.push('/');
      } else if (user.role === 'manager') {
        this.$router.push('/managerDashboard');
      } else {
        this.$router.push('/employeeDashboard');
      }
    }
  },
  watch: {
    $route() {
      this.currentUser = JSON.parse(localStorage.getItem('user'));
    }
  },
  mounted() {
    // For external updates (e.g., logout in another tab)
    window.addEventListener('storage', () => {
      this.currentUser = JSON.parse(localStorage.getItem('user'));
    });
  }
};
</script>
