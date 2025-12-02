<template>
    <div class="w-full mb-10">
        <h2 class="text-2xl font-bold mb-4">Pòsters destacats</h2>

        <div class="relative overflow-hidden">

            <!-- Botó anterior -->
            <button
                @click="prev"
                class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 text-black w-20 h-1/2 text-3xl flex items-center justify-center rounded shadow-lg z-50 hover:bg-opacity-70 transition"
            >
                ‹
            </button>

            <!-- Botó següent -->
            <button
                @click="next"
                class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 text-black w-20 h-1/2 text-3xl flex items-center justify-center rounded shadow-lg z-50 hover:bg-opacity-70 transition"
            >
                ›
            </button>


            <!-- Carrusel -->
            <div
                class="flex transition-transform duration-500"
                :style="{ transform: `translateX(-${currentIndex * 200}px)` }"
            >
                <div
                    v-for="movie in movies"
                    :key="movie.id"
                    class="w-48 h-64 flex-shrink-0 mx-2 cursor-pointer"
                    @click="goToMovie(movie.id)"
                >
                    <img
                        v-if="movie.url_poster"
                        :src="movie.url_poster"
                        :alt="movie.title"
                        class="w-full h-full object-cover rounded shadow-lg hover:scale-105 transition"
                    >
                    <div
                        v-else
                        class="w-full h-full bg-gray-300 flex items-center justify-center rounded"
                    >
                        Sense pòster
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
export default {
    props: {
        movies: Array,
        baseUrl: String
    },

    data() {
        return {
            currentIndex: 0,
            visibleCount: 3,
        };
    },

    methods: {
        next() {
            if (this.currentIndex < this.movies.length - this.visibleCount) {
                this.currentIndex++;
            }
        },
        prev() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
            }
        },
        goToMovie(id) {
            window.location = `${this.baseUrl}/${id}`;
        }
    }
};
</script>

<style scoped>
img {
    transition: transform 0.3s;
}
img:hover {
    transform: scale(1.05);
}
</style>
