<template>
  <div
    class="shift-block text-white px-2 py-1"
    :style="blockStyle"
  >
    <strong style="font-size: 0.85rem;">{{ employee.firstName }}</strong><br />
    <small>{{ startTime }} - {{ endTime }}</small>
  </div>
</template>

<script>
export default {
  props: {
    employee: Object,
    startTime: String,
    endTime: String
  },
  computed: {
    blockStyle() {
      return {
        backgroundColor: this.generateColor(this.employee.id),
        height: '50px', // 🔧 fixed height for all shifts
        borderRadius: '6px'
      };
    }
  },
  methods: {
    // Generate a color per employee ID for consistency
    generateColor(id) {
      const colors = ['#198754', '#0d6efd', '#6610f2', '#fd7e14', '#d63384', '#20c997'];
      return colors[id % colors.length];
    }
  }
};
</script>

<style scoped>
.shift-block {
  font-size: 0.75rem;
  line-height: 1.2;
  overflow: hidden;
}
</style>
