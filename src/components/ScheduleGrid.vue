<template>
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Day</th>
                    <th>Assign Shift</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="day in days" :key="day">
                    <th class="table-light text-start">{{ day }}</th>
                    <td>
                        <ShiftCell :day="day" :shifts="assignedShifts[day] || []"
                            @assign="$emit('assign-shift', $event)" />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script>
import ShiftCell from './ShiftCell.vue';

export default {
    name: 'ScheduleGrid',
    components: {
        ShiftCell
    },
    props: {
        assignedShifts: Object
    },
    data() {
        return {
            days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        };
    },
    methods: {
        handleDrop(day, slot, event) {
            const droppedData = JSON.parse(event.dataTransfer.getData('employee'));
            this.$emit('assign-shift', { day, slot, employee: droppedData });
        },
        assignShift({ day, slot, employee, startTime, endTime }) {
            const newShift = { employee, startTime, endTime };

            this.assignedShifts = {
                ...this.assignedShifts,
                [day]: {
                    ...(this.assignedShifts[day] || {}),
                    [slot]: newShift
                }
            };
        }
    },
};
</script>

<style scoped>
.drop-zone {
    min-height: 60px;
    cursor: pointer;
}
</style>
