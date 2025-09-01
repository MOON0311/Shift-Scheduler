<template>
  <div v-if="visible" class="modal-backdrop" @click.self="cancel">
    <div class="modal-content p-4">
      <h5 class="mb-3">Assign Shift for {{ employee.firstName }} {{ employee.lastName }}</h5>

      <div class="mb-3">
        <label class="form-label">Start Time</label>
        <input type="time" v-model="startTime" class="form-control" required />
      </div>

      <div class="mb-3">
        <label class="form-label">End Time</label>
        <input type="time" v-model="endTime" class="form-control" required />
      </div>

      <div class="text-end">
        <button class="btn btn-secondary me-2" @click="$emit('close')">Cancel</button>
        <button class="btn btn-danger me-2" v-if="canDelete" @click="$emit('delete')">Delete</button>
        <button class="btn btn-primary" @click="confirmShift">Confirm</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ShiftPopup',
  props: {
    visible: Boolean,
    employee: Object
  },
  data() {
    return {
      startTime: '',
      endTime: ''
    };
  },
  methods: {
    confirmShift() {
      if (this.startTime && this.endTime) {
        this.$emit('confirm', {
          employee: this.employee,
          startTime: this.startTime,
          endTime: this.endTime
        });
      }
    },
    cancel() {
      this.$emit('close');
    }
  },
  computed: {
    canDelete() {
      return !!this.employee; // Show delete if editing an existing shift
    }
  }
};
</script>

<style scoped>
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.4);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.modal-content {
  background: #fff;
  border-radius: 8px;
  max-width: 400px;
  width: 90%;
}
</style>
