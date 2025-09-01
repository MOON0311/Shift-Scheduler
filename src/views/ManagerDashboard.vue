<template>
  <div class="container mt-5">
    <h2 class="mb-4 text-center">Shift Scheduler</h2>

    <div
      v-if="feedbackMessage"
      :class="['alert', feedbackType === 'success' ? 'alert-success' : 'alert-danger', 'mt-3']"
    >
      {{ feedbackMessage }}
    </div>

    <div class="row align-items-start">
      <!-- Left: Employee Drag List -->
      <div class="col-md-4">
        <h5>Employees</h5>
        <draggable v-model="employees" item-key="id" group="employees" animation="200">
          <template #item="{ element }">
            <EmployeeCard :employee="element" />
          </template>
        </draggable>
      </div>

      <!-- Right: Schedule Grid -->
      <div class="col-md-8 pt-0 mt-0">
        <ScheduleGrid :assignedShifts="assignedShifts" @assign-shift="assignShift" />
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import draggable from 'vuedraggable';
import EmployeeCard from '../components/EmployeeCard.vue';
import ScheduleGrid from '../components/ScheduleGrid.vue';

export default {
  name: 'ManagerDashboard',
  components: { draggable, EmployeeCard, ScheduleGrid },
  data() {
    return {
      employees: [],
      assignedShifts: {},
      feedbackMessage: '',
      feedbackType: '' // "success" or "error"
    };
  },
  created() {
    this.fetchEmployees();
    this.fetchShifts();
  },
  methods: {
    async fetchEmployees() {
      const res = await fetch('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/get_employees.php');
      this.employees = await res.json();
    },

    async assignShift(payload) {
      const { day } = payload;

      // Case 1: Full replacement (e.g., edit/delete)
      if (Array.isArray(payload.shifts)) {
        this.assignedShifts = {
          ...this.assignedShifts,
          [day]: payload.shifts
        };

        return;
      }

      // Case 2: New shift (drag-drop)
      const { employee, startTime, endTime } = payload;

      if (!this.assignedShifts[day]) {
        this.assignedShifts[day] = [];
      }

      const alreadyAssigned = this.assignedShifts[day].some(
        shift => shift.employee?.id === employee.id
      );

      if (!alreadyAssigned) {
        try {
          const response = await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/save_shift.php', {
            user_id: employee.id,
            day,
            start_time: startTime,
            end_time: endTime
          });

          if (response.data.status !== 'success') {
            console.error('Failed to save shift:', response.data.message);
            this.showFeedback('Failed to save shift.', 'error');
          } else {
            this.showFeedback(`Shift assigned to ${employee.firstName} on ${day}`);
            await this.fetchShifts(); // Refresh from DB
          }
        } catch (err) {
          console.error('Server error while saving shift:', err);
          this.showFeedback('Server error while saving shift.', 'error');
        }
      } else {
        this.showFeedback(`${employee.firstName} is already assigned on ${day}`, 'error');
      }
    },

    async fetchShifts() {
      this.assignedShifts = {}; // Clear before reload

      try {
        const res = await axios.get('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/get_shift.php');
        const rawShifts = res.data;

        const grouped = {};
        rawShifts.forEach(shift => {
          if (!grouped[shift.day]) {
            grouped[shift.day] = [];
          }

          grouped[shift.day].push({
            id: shift.id,
            employee: shift.employee,
            startTime: shift.startTime,
            endTime: shift.endTime
          });
        });

        this.assignedShifts = grouped;
      } catch (err) {
        console.error('Failed to load shifts:', err);
        this.showFeedback('Failed to load shifts.', 'error');
      }
    },

    showFeedback(message, type = 'success') {
      this.feedbackMessage = message;
      this.feedbackType = type;

      setTimeout(() => {
        this.feedbackMessage = '';
        this.feedbackType = '';
      }, 3000);
    }
  }
};
</script>
