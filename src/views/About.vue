<template>
    <div class="container mt-4">
        <h2 class="mb-4">About Page</h2>

        <p class="mb-4">
            This Employee Shift Scheduler is a web-based management application designed to streamline the process of
            assigning, managing, and tracking employee work shifts. It allows managers to organize schedules efficiently
            using drag-and-drop features, while employees can view their assigned hours, submit availability requests,
            and update their personal profiles. The system is designed to be user-friendly, responsive, and suitable for
            businesses of all sizes.
        </p>


        <!-- Input Fields -->
        <!-- <div class="row mb-4 g-3">
            <div class="col-md-6">
                <input v-model="firstName" class="form-control" type="text" placeholder="Enter First Name" />
            </div>
            <div class="col-md-6">
                <input v-model="lastName" class="form-control" type="text" placeholder="Enter Last Name" />
            </div>
        </div> -->

        <!-- Welcome Message -->
        <!-- <div class="mb-4">
            <h4 v-if="fullName">Hello, {{ fullName }}!</h4>
        </div> -->

        <div v-if="user">
            <h3 class="mt-4">Welcome, {{ user.firstName }} {{ user.lastName }}!</h3>
        </div>
        <div v-else>
            <h5 class="mt-4 text-muted">You are not logged in.</h5>
        </div>

        <!-- Radio Buttons -->
        <div class="mb-4">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="mountain" value="mountain" v-model="selectedImage" />
                <label class="form-check-label" for="mountain">Mountain</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" id="ocean" value="ocean" v-model="selectedImage" />
                <label class="form-check-label" for="ocean">Ocean</label>
            </div>
        </div>

        <!-- Image Display -->
        <div v-if="selectedImage" class="text-center">
            <img :src="imageSrc" class="img-fluid rounded shadow" style="max-height: 400px;" />
        </div>
    </div>
</template>

<script>
export default {
    name: 'About',
    data() {
        return {
            firstName: '',
            lastName: '',
            selectedImage: '',
            user: JSON.parse(localStorage.getItem('user'))
        }
    },
    computed: {
        fullName() {
            return `${this.firstName} ${this.lastName}`.trim()
        },
        imageSrc() {
            if (this.selectedImage === 'mountain') {
                return new URL('../assets/mountain.jpg', import.meta.url).href
            } else if (this.selectedImage === 'ocean') {
                return new URL('../assets/ocean.jpg', import.meta.url).href
            }
            return ''
        }
    }
}
</script>
