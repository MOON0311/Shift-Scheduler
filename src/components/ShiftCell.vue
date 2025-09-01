<template>
    <div class="shift-cell p-2" @dragover.prevent @drop.prevent="onDrop">
        <ShiftBlock v-for="shift in sortedShifts" :key="shift.id || `${shift.startTime}-${shift.employee.id}`"
            :employee="shift.employee" :startTime="shift.startTime" :endTime="shift.endTime" @click="editShift(shift)"
            class="mb-1" />

        <!-- Drop zone text -->
        <div v-if="shifts.length === 0" class="text-muted">Drop here</div>

        <!-- Popup -->
        <ShiftPopup v-if="showPopup" :visible="showPopup" :employee="droppedEmployee" @confirm="assignShift"
            @close="showPopup = false" @delete="deleteShift" />
    </div>
</template>

<script>
import axios from 'axios';
import ShiftPopup from './ShiftPopup.vue';
import ShiftBlock from './ShiftBlock.vue';

export default {
    name: 'ShiftCell',
    components: { ShiftPopup, ShiftBlock },
    props: {
        day: String,
        shifts: Array
    },
    data() {
        return {
            showPopup: false,
            droppedEmployee: null,
            editingShift: null
        };
    },
    methods: {
        onDrop(event) {
            const data = JSON.parse(event.dataTransfer.getData('employee'));
            this.droppedEmployee = data;
            this.showPopup = true;
        },
        async assignShift({ startTime, endTime }) {
            const updated = [...this.shifts];

            const newShift = {
                employee: this.droppedEmployee,
                startTime,
                endTime
            };

            if (this.editingShift) {
                const index = updated.findIndex(s => s === this.editingShift);
                if (index !== -1) {
                    // Retain the ID of the original shift
                    newShift.id = this.editingShift.id;
                    updated[index] = newShift;

                    // ✅ Update in database
                    if (this.editingShift.id) {
                        try {
                            await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/update_shift.php', {
                                id: this.editingShift.id,
                                start_time: startTime,
                                end_time: endTime
                            });
                        } catch (err) {
                            console.error('Failed to update shift in DB:', err);
                        }
                    }
                }
            } else {
                updated.push(newShift);
            }

            this.showPopup = false;

            if (this.editingShift) {
                this.editingShift = null;

                // ✅ Full replacement emit for edit
                this.$emit('assign', {
                    day: this.day,
                    shifts: updated
                });
            } else {
                // ✅ Emit single shift for drag/drop
                this.$emit('assign', {
                    day: this.day,
                    employee: this.droppedEmployee,
                    startTime,
                    endTime
                });
            }
        },
        editShift(shift) {
            this.droppedEmployee = shift.employee;
            this.editingShift = shift;
            this.showPopup = true;
        },
        async deleteShift() {
            const updated = this.shifts.filter(s => s.id !== this.editingShift.id);

            try {
                await axios.post('https://mercury.swin.edu.au/cos30043/s105239948/Project/php/delete_shift.php', {
                    id: this.editingShift.id
                });

                this.$emit('assign', {
                    day: this.day,
                    shifts: updated
                });

                this.showPopup = false;
                this.editingShift = null;
            } catch (err) {
                console.error('Failed to delete shift from DB:', err);
            }
        }
    },
    computed: {
        sortedShifts() {
            return [...this.shifts].sort((a, b) => {
                return a.startTime.localeCompare(b.startTime); // "08:00" < "12:00"
            });
        }
    }
};
</script>

<style scoped>
.shift-cell {
    min-height: 80px;
    border: 1px dashed #ccc;
    background: #f9f9f9;
    position: relative;
}
</style>
