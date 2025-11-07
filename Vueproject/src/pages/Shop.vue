<template>
    <section class="pt-[120px]">
        <div class="container ">
            <div class="w-full pb-15 text-center">
                <h3 class="font-inter text-[36px] leading-[48px] text-[#000] font-semibold">Explore Our Products</h3>
            </div>
            <div class="flex gap-[30px]">
                <div class="w-1/5">
                    <div class="border-1 border-[#ddd] pb-3">
                        <h2 class="text-[20px] text-white font-inter font-medium bg-[#DB4444] px-3 py-2 mb-3">Categories</h2>
                        <div class="flex flex-col gap-4">
                            <div v-for="category in categories" :key="category.id">
                                <label class="py-1 px-4 w-full">
                                    <input type="checkbox" :value="category.id" v-model="selectedCategories" @change="onFilterChange">
                                    {{ category.category_name }}
                                </label>
                            </div>
                        </div>
                    </div>
                     <div class="border-1 border-[#ddd] pb-3">
                        <h2 class="text-[20px] text-white font-inter font-medium bg-[#DB4444] px-3 py-2 mb-3">Colors</h2>
                        <div class="flex flex-col gap-4">
                            <div v-for="color in colors" :key="color.id">
                                <label class="py-1 px-4 w-full">
                                    <input type="checkbox" :value="color.id" v-model="selectedColors" @change="onFilterChange">
                                    {{ color.color_name }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="pb-3">
                        <h2 class="text-[20px] text-white font-inter font-medium bg-[#DB4444] px-3 py-2 mb-3">Price</h2>
                            <!-- Labels -->
                        <div class="flex justify-between mb-4 mt-3 px-2">
                            <span class="text-gray-700">Min: {{ minVal }}</span>
                            <span class="text-gray-700">Max: {{ maxVal }}</span>
                        </div>

                        <!-- Slider -->
                        <div class="relative h-2">
                            <!-- Background Track -->
                            <div class="absolute top-1/2 -translate-y-1/2 w-full h-2 bg-gray-200 rounded"></div>

                            <!-- Selected Range Highlight -->
                            <div class="absolute top-1/2 -translate-y-1/2 h-2 bg-[#DB4444] rounded" :style="trackStyle"></div>

                            <!-- Min Thumb -->
                            <input type="range" :min="min" :max="max" v-model.number="minVal" @input="onFilterChange()" class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-20" />

                            <!-- Max Thumb -->
                            <input type="range" :min="min" :max="max" v-model.number="maxVal" @input="onFilterChange()"  class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-20" />
                        </div>
                    </div>
                </div>
                <div class="w-5/6">
                    <div class="flex gap-x-4 gap-y-15 flex-wrap">
                        <div v-for="(product, index) in PaginatedProducts" :key="index" class="w-[23.2%]">
                            <router-link :to="`/product/details/${product.id}`">
                            <div class="bg-[#F5F5F5] relative py-9 flex items-center justify-center rounded-[4px]">
                                <img :src="`http://127.0.0.1:8000/uploads/product/preview/${product.preview}`" alt="">
                                <div
                                    class="bg-[#DB4444] py-1 px-3 text-[12px] text-[#FAFAFA] font-popi font-normal leading-4 rounded-[4px] absolute top-3 left-3">
                                    -40%
                                </div>
                            </div>
                            <div>
                                <h3 class="text-[#000000] text-[16px] font-popi font-medium leading-6 pb-2 pt-4">{{
                                    product.product_name }}</h3>
                                <p v-if="product.rel_to_inventories"  class="space-x-3"><span class="text-[#DB4444] text-[16px] font-popi font-medium leading-6">${{ product.rel_to_inventories[0].discount_price }}</span> <del v-if="product.discount" class="text-[rgba(0,0,0,0.5)] text-[16px] font-popi font-medium leading-6">${{ product.rel_to_inventories[0].price }}</del></p>
                                <div class="flex gap-x-3 pt-2">
                                    <div class="space-x-1">
                                        <i v-for="star in 5" :key="star" class="fa-solid fa-star text-[#FFAD33]"></i>
                                    </div>
                                    <div>
                                        <span class="text-[rgba(0,0,0,0.5)] text-[14px] font-popi font-medium">(88)</span>
                                    </div>
                                </div>
                            </div>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full py-30 text-center">
                <vue-awesome-paginate 
                :total-items="all_products.length" 
                :items-per-page="itemperPage" 
                v-model="currentPage">

                <template #prev-button>
                    <i class="fa fa-chevron-left"></i>
                </template>
                <template #next-button>
                    <i class="fa fa-chevron-right"></i>
                </template>
                </vue-awesome-paginate>
            </div>
        </div>
    </section>
</template>

<script setup>

import { onMounted, ref, computed } from 'vue'
import store from '@/store';
import axios from 'axios';

const categories = computed(() => store.getters.categories)
const colors = computed(() => store.getters.colors)
const all_products = ref([])

const currentPage = ref(1);
const itemperPage = 6


const min = 0
const max = 500000
const minVal = ref(0)
const maxVal = ref(500000)


const trackStyle = computed(() => {
  const left = ((minVal.value - min) / (max - min)) * 100
  const right = ((maxVal.value - min) / (max - min)) * 100
  return {
    left: `${left}%`,
    width: `${right - left}%`,
  }
})

const selectedCategories = ref([])
const selectedColors = ref([])

onMounted(() => {
    fetchAllProducts()
})

const fetchAllProducts = () => {
    axios.post('http://127.0.0.1:8000/api/search', {
        category_ids: []
    })
    .then(response => {
        all_products.value = response.data.products  
    })
        .catch(error => {
        console.log(error);
        
    })
}
const onFilterChange = () => {
    axios.post('http://127.0.0.1:8000/api/search', {
        category_ids: selectedCategories.value,
        colors_ids: selectedColors.value,
        min_price: minVal.value,
        max_price: maxVal.value,
    })
    .then(response => {
        all_products.value = response.data.products  
    })
        .catch(error => {
        console.log(error);
        
    })
}



const PaginatedProducts = computed(() => {
    const start = (currentPage.value - 1) * itemperPage
    const end = start + itemperPage
    return all_products.value.length ? all_products.value.slice(start, end):[]

})


</script>

<style>
.pagination-container {
    display: flex;
    column-gap: 10px;
}
.paginate-buttons {
    height: 40px;
    width: 40px;
    border-radius: 20px;
    cursor: pointer;
    background-color: rgb(242, 242, 242);
    border: 1px solid rgb(217, 217, 217);
    color: black;
}
.paginate-buttons:hover {
    background-color: #d8d8d8;
}
.active-page {
    background-color: #3498db;
    border: 1px solid #3498db;
    color: white;
}

input[type='range']::-webkit-slider-thumb {
  appearance: none;
  height: 20px;
  width: 20px;
  background: #DB4444;
  border-radius: 50%;
  cursor: pointer;
  pointer-events: auto;
}
input[type='range']::-moz-range-thumb {
  height: 20px;
  width: 20px;
  background: #DB4444;
  border-radius: 50%;
  cursor: pointer;
  pointer-events: auto;
}


</style>