<template>
    <section class="py-[120px]">
        <div class="container">
            <div class="flex shadow-abc py-6 px-10 items-center mb-10">
                <div class="w-[30%]">
                    <span class="font-popi font-normal text-[16px] text-[#000] leading-6">Product</span>
                </div>
                <div class="w-[30%]">
                    <span class="font-popi font-normal text-[16px] text-[#000] leading-6">Price</span>
                </div>
                <div class="w-[20%]">
                    <span class="font-popi font-normal text-[16px] text-[#000] leading-6">Quantity</span>
                </div>
                <div class="w-[20%] text-right">
                    <span class="font-popi font-normal text-[16px] text-[#000] leading-6">Subtotal</span>
                </div>
            </div>
            <form @submit.prevent="update">
                <div class="flex shadow-abc py-6 px-10 items-center mb-10" v-for="(cart, index) in carts"
                    :key="cart.id">
                    <div class="w-[30%] flex space-x-5 items-center">
                        <img width="50"
                            :src="`http://127.0.0.1:8000/uploads/product/preview/${cart.rel_to_product.preview}`"
                            alt="">
                        <span class="font-popi font-normal text-[16px] text-[#000] leading-6">{{
                            cart.rel_to_product.product_name }}</span>
                    </div>
                    <div class="w-[30%]">
                        <span class="font-popi font-normal text-[16px] text-[#000] leading-6">${{
                            cart.inventory.discount_price }}</span>
                    </div>
                    <div class="w-[20%]">
                        <div
                            class="flex justify-between items-center w-[72px] border-1 border-[rgba(0,0,0,0.39)] rounded-[4px] py-[6px] px-3">
                            <p class="text-[16px] text-[#000] font-poppins font-normal leading-6">
                                <input type="text" v-model.number="cart.quantity"
                                    class="text-[16px] text-[#000] font-poppins font-normal leading-6 w-full outline-0">
                            </p>
                            <p>
                                <i class="fa fa-chevron-up" @click="increment(index)"></i>
                                <i class="fa fa-chevron-down" @click="decrement(index)"></i>
                            </p>
                        </div>
                    </div>
                    <div class="w-[20%] text-right">
                        <span class="font-popi font-normal text-[16px] text-[#000] leading-6">${{
                            cart.inventory.discount_price * cart.quantity }}</span>
                    </div>
                </div>
                <div class="flex justify-between">
                    <a href=""
                        class="border-1 border-[#000] rounded-[4px] py-4 px-12 text-[16px] font-popi font-medium text-[#000] leading-6">Return
                        to Shop</a>
                    <button type="submit"
                        class="border-1 border-[#000] rounded-[4px] py-4 px-12 text-[16px] font-popi font-medium text-[#000] leading-6">Update
                        Cart</button>
                </div>
            </form>
            <div class="flex justify-end pt-[110px]">
                <div class=" w-[40%] border-1 border-[#000] rounded-[4px] px-6 py-8">
                    <h3 class="text-[20px] text-[#000] font-medium font-popi leading-7 pb-6">Cart Total</h3>

                    <div
                        class="flex justify-between text-[16px] text-[#000] font-normal font-popi leading-6 pb-4 mb-4 border-b border-[#000]">
                        <span>Subtotal</span>
                        <span>${{ subtotal }}</span>
                    </div>
                    <div
                        class="flex justify-between text-[16px] text-[#000] font-normal font-popi mb-4 leading-6 pb-4 border-b border-[#000]">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="flex justify-between text-[16px] text-[#000] font-normal font-popi leading-6 pb-4">
                        <span>Total</span>
                        <span>${{ subtotal }}</span>
                    </div>
                    <div class="text-center">
                        <router-link to="/checkout"
                            class="bg-[#DB4444] text-white rounded-[4px] py-4 px-12 text-[16px] font-popi font-medium text-[#000] leading-6">Procees
                            to checkout</router-link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>


<script setup>
import { ref, computed, watch } from 'vue'
import { useStore } from 'vuex'
import useAuth from '@/composables/useAuth'
import axios from 'axios'
import Swal from "sweetalert2";
const store = useStore()

const { user, isAuthenticated, logout } = useAuth()

watch(user, (newUser) => {
    store.dispatch('get_carts', newUser.id)
})
const carts = computed(() => store.getters.carts)

const totalCart = computed(() => {
    return carts.value.length
})

const increment = (index) => {
    carts.value[index].quantity++
    update2()
}
const decrement = (index) => {
    if (carts.value[index].quantity > 1) {
        carts.value[index].quantity--
        update2()
    }
    
}

const subtotal = computed(() => 
    carts.value.reduce((acc, cart) => acc + cart.inventory.discount_price * cart.quantity,0) 
)

const update = () => {
    const updateCarts = carts.value.map(cart => ({
        id:cart.id,
        quantity:cart.quantity,
    }))

    axios.post('http://127.0.0.1:8000/api/cart/update', {
        carts: updateCarts,
    })
    .then(response => {
        Swal.fire({
            position: "bottom-end",
            icon: "success",
            title: response.data.success,
            showConfirmButton: false,
            timer: 1500
        });
    })
    .catch(error => {
        console.log(error);
    })
}
const update2 = () => {
    const updateCarts = carts.value.map(cart => ({
        id:cart.id,
        quantity:cart.quantity,
    }))

    axios.post('http://127.0.0.1:8000/api/cart/update', {
        carts: updateCarts,
    })
    .then(response => {
        // Swal.fire({
        //     position: "bottom-end",
        //     icon: "success",
        //     title: response.data.success,
        //     showConfirmButton: false,
        //     timer: 1500
        // });
    })
    .catch(error => {
        console.log(error);
    })
}

</script>