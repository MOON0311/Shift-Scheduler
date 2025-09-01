<template>
  <div class="container mt-4">
    <h1 class="text-center">Welcome to the Employee Shift Scheduler</h1>
    <p class="lead text-center">
      This system helps managers assign shifts and employees track their work schedules effectively.
    </p>

    <div class="row mt-5">
      <div class="col-md-6 mb-3">
        <img src="../assets/home1.jpg" class="img-fluid rounded shadow-sm" alt="Shift Management" />
      </div>
      <div class="col-md-6 mb-3">
        <img src="../assets/home2.jpg" class="img-fluid rounded shadow-sm" alt="Team Collaboration" />
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Home'
}
</script>

<style scoped>
img {
  max-height: 300px;
  object-fit: cover;
}
</style>
