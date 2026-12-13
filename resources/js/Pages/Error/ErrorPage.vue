<script setup>
import { computed } from "vue";
import ShopLayout from "@/Layouts/ShopLayout.vue";


const props = defineProps({
    data: Object,
});

const { message, status } = props.data;

const error = computed(() => {
    switch (status) {
        case 400:
            return "Bad Request";
        case 401:
            return "Unauthorized";
        case 403:
            return "Forbidden";
        case 404:
            return "Not Found";
        case 500:
            return "Internal Server Error";
        default:
            return "An unexpected error occurred";
    }
});
</script>

<template>
    <ShopLayout title="Error">
        <div class="text-center mt-12">
            <h1 class="text-6xl text-red-600 font-bold" style="font-size: 40px">
                {{ error }}
            </h1>
            <p class="text-2xl my-5" style="font-size: 25px">{{ message }}</p>
        </div>
    </ShopLayout>
</template>
