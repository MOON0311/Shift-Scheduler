<template>
  <div class="container mt-5">
    <h2 class="mb-4 text-center">My Shifts</h2>

    <div v-if="shifts.length === 0" class="text-muted text-center">
      No shifts assigned yet.
    </div>

    <div v-else>
      <div v-for="(shiftsForDay, day) in groupedShifts" :key="day" class="mb-4">
        <h5 class="text-start">{{ day }}</h5>
        <ul class="list-group">
          <li
            v-for="shift in shiftsForDay"
            :key="shift.id"
            class="list-group-item d-flex justify-content-between"
          >
            <span>
              {{ shift.startTime }} - {{ shift.endTime }}
            </span>
            <span class="text-muted">
              {{ shift.employee.firstName }} {{ shift.employee.lastName }}
            </span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'EmployeeDashboard',
  data() {
    return {
      shifts: []
    };
  },
  computed: {
    groupedShifts() {
      const grouped = {};
      this.shifts.forEach(shift => {
        if (!grouped[shift.day]) {
          grouped[shift.day] = [];
        }
        grouped[shift.day].push(shift);
      });
      return grouped;
    }
  },
  async mounted() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user || !user.id) return;

    try {
      const res = await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/get_user_shift.php', {
        user_id: user.id
      });

      this.shifts = res.data;
    } catch (err) {
      console.error('Failed to load user shifts:', err);
    }
  }
};
</script>
