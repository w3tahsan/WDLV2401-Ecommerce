<template>
    <Sidebar></Sidebar>
    <NewArrival title="New Arrivals" :items="newproducts" className2="hidden" className1="block pb-30"></NewArrival>
    <Category></Category>
    <!-- <BestSelling></BestSelling> -->
    <NewArrival title="Best Selling Products" :items="bestsellingproducts" className1="hidden"></NewArrival>
    <ExploreProduct></ExploreProduct>
</template>

<script setup>
import Sidebar from '@/components/Sidebar.vue'
import NewArrival from '@/components/NewArrival.vue'
import Category from '@/components/Category.vue'
import ExploreProduct from '@/components/ExploreProduct.vue'

import { useStore } from 'vuex'
import { computed } from 'vue'
const store = useStore()

const newproducts = computed(()=> store.getters.new_products)


const bestsellingproducts = [
    {
        id: 1,
        name: 'Best Selling 1',
        price: 800,
        discountprice: 750,
        image:'https://placehold.co/150'
    },
    {
        id: 2,
        name: 'Best Selling 2',
        price: 500,
        discountprice: 470,
        image:'https://placehold.co/150'
    },
    {
        id: 3,
        name: 'Best Selling 3',
        price: 1500,
        discountprice: 1250,
        image:'https://placehold.co/150'
    },
    {
        id: 4,
        name: 'Best Selling 4',
        price: 1020,
        discountprice: 990,
        image:'https://placehold.co/150'
    },
]


</script>