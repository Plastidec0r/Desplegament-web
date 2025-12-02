<template>
    <div class="w-full mb-10">

        <h2 class="text-2xl font-bold mb-4">Pòsters destacats</h2>

        <div class="relative overflow-hidden">

            <div
                class="flex transition-transform duration-500"
                :style="{ transform: `translateX(-${currentIndex * 200}px)` }"
            >
                <div
                    v-for="movie in movies"
                    :key="movie.id"
                    class="w-48 flex-shrink-0 mx-2 cursor-pointer"
                    @click="goToMovie(movie.id)"
                >
                    <img
                        v-if="movie.url_poster"
                        :src="movie.url_poster"
                        :alt="movie.title"
                        class="rounded shadow-lg hover:scale-105 transition"
                    >
                    <div
                        v-else
                        class="w-full h-64 bg-gray-300 flex items-center justify-center rounded"
                    >
                        Sense pòster
                    </div>
                </div>
            </div>

            <!-- Botons del carrusel -->
            <button
                @click="prev"
                class="absolute top-1/2 left-2 -translate-y-1/2 bg-white p-2 rounded-full shadow hover:bg-gray-100"
            >
                ‹
            </button>

            <button
                @click="next"
                class="absolute top-1/2 right-2 -translate-y-1/2 bg-white p-2 rounded-full shadow hover:bg-gray-100"
            >
                ›
            </button>

        </div>

    </div>
</template>

<script>
export default {
    props: {
        movies: {
            type: Array,
            required: true,
        }
    },

    data() {
        return {
            currentIndex: 0,
        };
    },

    methods: {
        next() {
            if (this.currentIndex < this.movies.length - 1) {
                this.currentIndex++;
            }
        },
        prev() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
            }
        },
        goToMovie(id) {
            window.location = `/movies/${id}`;
        }
    }
};
</script>

<style scoped>
/* Opcional per suavitzar animacions */
</style>
