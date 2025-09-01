<template>
    <div class="container mt-4">
        <h2 class="mb-3">News</h2>

        <!-- Filter Inputs -->
        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <input type="text" v-model="filters.title" class="form-control" placeholder="Search by Title" />
            </div>
            <div class="col-md-3">
                <input type="text" v-model="filters.content" class="form-control" placeholder="Search by Content" />
            </div>
            <div class="col-md-3">
                <input type="text" v-model="filters.category" class="form-control" placeholder="Search by Category" />
            </div>
            <div class="col-md-3">
                <input type="date" v-model="filters.date" class="form-control" />
            </div>
        </div>

        <!-- News Cards -->
        <div class="row">
            <div class="col-md-4 mb-4" v-for="item in paginatedNews" :key="item.id">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ item.title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ item.date }} | {{ item.category }}</h6>
                        <p class="card-text">{{ item.content }}</p>
                        <button @click="likeNews(item)" class="btn btn-outline-primary">
                            👍 Like ({{ item.likes }})
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty placeholders to maintain layout -->
            <div v-for="n in emptySlots" :key="'empty-' + n" class="col-md-4 mb-4 d-none d-md-block">
                <div class="invisible card h-100"></div>
            </div>

        </div>

        <paginate v-if="totalPages > 1" :page-count="totalPages" :click-handler="handlePageClick" :prev-text="'Prev'"
            :next-text="'Next'" :container-class="'pagination justify-content-center'" :page-class="'page-item'"
            :page-link-class="'page-link'" :prev-class="'page-item'" :prev-link-class="'page-link'"
            :next-class="'page-item'" :next-link-class="'page-link'" :active-class="'active'" />

    </div>
</template>

<script>
import Paginate from 'vuejs-paginate-next'

export default {
    components: {
        Paginate
    },
    data() {
        return {
            news: [],
            currentPage: 1,
            itemsPerPage: 9,
            filters: {
                title: '',
                content: '',
                category: '',
                date: ''
            }
        }
    },
    computed: {
        filteredNews() {
            return this.news.filter((item) => {
                return (
                    (!this.filters.title || item.title.toLowerCase().includes(this.filters.title.toLowerCase())) &&
                    (!this.filters.content || item.content.toLowerCase().includes(this.filters.content.toLowerCase())) &&
                    (!this.filters.category || item.category.toLowerCase().includes(this.filters.category.toLowerCase())) &&
                    (!this.filters.date || item.date === this.filters.date)
                )
            })
        },
        paginatedNews() {
            const start = (this.currentPage - 1) * this.itemsPerPage
            return this.filteredNews.slice(start, start + this.itemsPerPage)
        },
        totalPages() {
            return Math.ceil(this.filteredNews.length / this.itemsPerPage)
        },
        emptySlots() {
            const remainder = this.paginatedNews.length % 3
            return remainder === 0 ? 0 : 3 - remainder
        }
    },
    methods: {
        // called by the Paginate component
        handlePageClick(page) {
            this.currentPage = page
        },
        likeNews(newsItem) {
            fetch("php/apis.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    action: "like",
                    id: newsItem.id
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "success") {
                        newsItem.likes += 1;
                    }
                });
        }
    },
    watch: {
        filters: {
            handler() {
                this.currentPage = 1
            },
            deep: true
        }
    },
    mounted() {
        fetch("php/apis.php?action=load")
            .then(res => res.json())
            .then(data => {
                this.news = data;
            });
    }
}
</script>

<style scoped>
.card-row {
    min-height: 600px;
}
</style>
