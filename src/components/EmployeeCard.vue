<template>
    <div class="card p-2 mb-2 shadow-sm" draggable="true" @dragstart="onDragStart">
        <strong>{{ employee.firstName }} {{ employee.lastName }}</strong>
        <div class="text-muted">{{ employee.username }}</div>
    </div>
</template>

<script>
export default {
    name: 'EmployeeCard',
    props: {
        employee: Object
    },
    methods: {
        onDragStart(event) {
            event.dataTransfer.setData('employee', JSON.stringify(this.employee));
        }
    }
};
</script>
