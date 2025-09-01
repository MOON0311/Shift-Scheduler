import { createRouter, createWebHashHistory } from 'vue-router'
import Home from '../views/Home.vue'
import News from '../views/News.vue'
import About from '../views/About.vue'
import Login from '../views/Login.vue'
import EmployeeDashboard from '../views/EmployeeDashboard.vue'
import ManagerDashboard from '../views/ManagerDashboard.vue'
import Profile from '../views/Profile.vue'
import Register from '../views/Register.vue'
import EmployeeList from '../views/EmployeeList.vue'

const routes = [
  { path: '/', component: Home },
  { path: '/about', component: About },
  { path: '/login', component: Login },
  { 
    path: '/news', 
    component: News,
    meta: { requiresAuth: true }
  },
  {
    path: '/employeeDashboard',
    component: EmployeeDashboard,
    meta: { requiresAuth: true, role: 'worker' }
  },
  {
    path: '/managerDashboard',
    component: ManagerDashboard,
    meta: { requiresAuth: true, role: 'manager' }
  },
  {
    path: '/register',
    component: Register,
    meta: { requiresAuth: true, role: 'manager' }
  },
  {
    path: '/employeeList',
    component: EmployeeList,
    meta: { requiresAuth: true, role: 'manager' }
  },
  {
    path: '/profile',
    component: Profile,
    meta: { requiresAuth: true }
  }
]

const router = createRouter({
  history: createWebHashHistory('/cos30043/s105239948/Project/'),
  routes
})

router.beforeEach((to, from, next) => {
  const user = JSON.parse(localStorage.getItem('user'));

  if (to.meta.requiresAuth) {
    if (!user) {
      return next('/login');
    }

    if (to.meta.role && user.role !== to.meta.role) {
      return next('/login');
    }
  }

  console.log('Navigating to: ', to.path);

  next();
});

export default router
