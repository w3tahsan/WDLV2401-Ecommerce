<template>
    <header class="bg-[#000] py-3">
        <div class="container">
            <div class="flex">
                <div class="left w-[70%] text-right">
                    <span class="text-[#FAFAFA] text-[14px] leading-[21px] font-normal font-popi">Summer Sale For All
                        Swim Suits And Free Express Delivery - OFF 50%!</span>
                    <a href=""
                        class="text-[#FAFAFA] text-[14px] leading-[21px] font-semibold font-popi ml-2">ShopNow</a>
                </div>
                <div class="right w-[30%] text-right">
                    <select class="text-[#FAFAFA] text-[14px] leading-[21px] font-normal font-popi bg-[#000]">
                        <option value="" class="text-[#FAFAFA] text-[14px] leading-[21px] font-normal font-popi">English
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </header>
    <nav class="pt-10 pb-4 border-b-1 border-[rgba(0,0,0,0.3)]">
        <div class="container">
            <div class="flex items-center">
                <div class="w-[20%]">
                    <img :src="logo" alt="">
                </div>
                <div class="w-[40%]">
                    <ul class="flex justify-center">
                        <li class="mr-12 text-[16px] text-[#000] font-popi leading-[24px]"><router-link
                                to="/">Home</router-link></li>
                        <li class="mr-12 text-[16px] text-[#000] font-popi leading-[24px]"><router-link
                                to="/shop">Shop</router-link></li>
                        <li class="mr-12 text-[16px] text-[#000] font-popi leading-[24px]"><a href="">About</a></li>
                        <li class="mr-12 text-[16px] text-[#000] font-popi leading-[24px]"><a href="">Signup</a></li>
                    </ul>
                </div>
                <div class="w-[25%]">
                    <form class="relative">
                        <input v-model="search" class="bg-[#F5F5F5] rounded-[4px] py-[10px] pl-5 pr-3 w-full" type="text"
                            placeholder="what are you looking for?">
                        <button class="absolute top-[50%] -translate-[50%] right-1 z-10">
                            <i class="fa-solid fa-magnifying-glass text-black"></i>
                        </button>

                        <ul v-if="search.trim() && filteredlist.length > 0" class="absolute z-10 w-full bg-white border border-gray-200 rounded shadow mt-1 max-h-11">
                            <li v-for="product in filteredlist" :key="product.index" class="flex gap-3 bg-gray-100">
                                <img :src="`http://127.0.0.1:8000/uploads/product/preview/${product.preview}`" width="50" height="50" alt="">
                                <router-link to="" class="block p-2 bg-gray-100 rounded text-black flex-grow-1">
                                    {{ product.product_name }}
                                </router-link>
                            </li>
                        </ul>
                        <div v-else-if="search.trim()" class="absolute z-10 w-full bg-white border border-gray-200 rounded shadow mt-1 px-2">
                            No Matches Found
                        </div>
                    </form>
                </div>
                <div class="w-[15%]">
                    <div class="flex justify-end gap-6">
                        <a href="" class="text-[30px] text-[#000]">
                            <i class="fa-regular fa-heart"></i>
                        </a>
                        <router-link to="/cart" class="text-[30px] text-[#000] relative">
                            <i class="fa-solid fa-cart-arrow-down"></i>
                            <i class="absolute top-[-5px] right-0 w-[20px] h-[20px] rounded-[50%] bg-red-500 text-white z-10 leading-[20px] text-[16px] text-center">{{ totalCart }}</i>
                        </router-link>
                        <router-link to="/profile" class="text-[30px] text-[#000]">
                            <i class="fa-regular fa-user"></i>
                        </router-link>
                        <a @click="logout" v-if="user" class="text-[30px] text-[#000]">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
</template>

<script setup>
import logo from '@/assets/images/logo.png'

import Homepage from '../pages/Homepage.vue'
import Shop from '../pages/Shop.vue'
import { watch, computed, ref, onMounted } from 'vue'
const { user, isAuthenticated, logout } = useAuth()
import useAuth from '@/composables/useAuth'
import { useStore } from 'vuex'

const store = useStore()

onMounted(() => {
    store.dispatch('getAllProducts')
})

const all_products = computed(()=> store.getters.all_products)

components: { Homepage, Shop }


watch(user, (newUser) => {
    store.dispatch('get_carts', newUser.id)    
})
const carts = computed(() => store.getters.carts)

const totalCart = computed(() => {
    return carts.value.length
})

const search  = ref('')
const filteredlist = computed(() => {
    const term = search.value.toLowerCase().trim()
    return all_products.value.filter(product => 
        product.product_name.toLowerCase().includes(term) || product.long_desp.toLowerCase().includes(term) || product.short_desp.toLowerCase().includes(term)

    )
})


</script>