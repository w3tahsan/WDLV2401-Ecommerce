<template>
    <section class="pt-[120px]">
        <div class="container ">
            <div class="w-full pb-15 text-center">
                <h3 class="font-inter text-[36px] leading-[48px] text-[#000] font-semibold">Explore Our Products</h3>
            </div>
            <div class="flex gap-x-7 gap-y-15 flex-wrap">
                <div v-for="product in loadProducts" :key="product.id" class="w-[23.2%]">
                    <div class="bg-[#F5F5F5] relative py-9 flex items-center justify-center rounded-[4px]">
                        <img :src="`http://127.0.0.1:8000/uploads/product/preview/${product.preview}`" alt="">
                        <div v-if="product.discount" class="bg-[#DB4444] py-1 px-3 text-[12px] text-[#FAFAFA] font-popi font-normal leading-4 rounded-[4px] absolute top-3 left-3">
                            -{{product.discount}} %
                        </div>
                    </div>
                    <div>
                        <h3 class="text-[#000000] text-[16px] font-popi font-medium leading-6 pb-2 pt-4">
                            <router-link :to="`/product/details/${product.id}`">{{ product.product_name }}</router-link>
                        </h3>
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
                </div>
            </div>
            <div class="w-full py-30 text-center">
                <a @click="loadMore" :hidden="length >= all_products.length" class="bg-[#DB4444] cursor-pointer py-4 px-12 rounded-[4px] text-[#FAFAFA] font-popi text-[16px] leading-6 font-medium">View More Products</a>
            </div>
        </div>
    </section>
</template>

<script setup>
import ProductDetails from '@/pages/ProductDetails.vue'

import {onMounted, ref, computed} from 'vue'

const length = ref(4)

const loadMore = () => {
    if (length.value >= all_products.value.length) return;
    length.value += 8
}

const loadProducts = computed(() => {
    return all_products.value.slice(0, length.value)
})

import { useStore } from 'vuex'
const store = useStore()

const all_products = computed(()=> store.getters.all_products)


</script>