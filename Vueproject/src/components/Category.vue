<template>
    <section class="pt-[80px]">
        <div class="container border-b-1 border-[rgba(0,0,0,0.3)] pb-32">
            <div class="w-full pb-15">
                <h3 class="font-inter text-[36px] leading-[48px] text-[#000] font-semibold">Browse By Category</h3>
            </div>
            <div class="flex gap-x-7">
                <div v-for="category in categories" :key="category.id" class="w-1/6">
                    <div class="border-1 border-[rgba(0,0,0,0.31)] py-6 flex flex-col items-center justify-center rounded-[4px]">
                        <img :src="`http://127.0.0.1:8000/uploads/category/${category.category_image}`" width="50" alt="">
                        <p class="text-[16px] text-[#000000] font-popi font-normal leading-6 pt-4 text-center">{{ category.category_name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import category from '@/assets/images/category.png'

import { computed } from 'vue';
import { useStore } from 'vuex';

const store = useStore()
const categories = computed(()=>store.state.categories)
</script>