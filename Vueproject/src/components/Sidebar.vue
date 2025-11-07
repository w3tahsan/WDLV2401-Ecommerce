<template>
    <section>
        <div class="container">
            <div class="flex items-center">
                <div class="w-[20%] border-r-1 border-[rgba(0,0,0,0.31)] pt-10">
                    <ul>
                        <li v-for="(category, index) in categories" :key="category.id" :class="index !== categories.length - 1 ? 'pb-4 leading-0' : ''" ><a class="text-[16px] text-[#000000] font-popi font-normal leading-6" href="">{{ category.category_name }}</a></li>
                    </ul>
                </div>
                <div class="w-[80%] pl-11 pt-10">
                    <a href="">
                        <img :src="banner" alt="" class="w-full">
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
    import banner from '@/assets/images/banner.png'


import { computed } from 'vue';
import { useStore } from 'vuex';

const store = useStore()
const categories = computed(()=>store.state.categories)
</script>