<template>
    <section class="pb-[140px]">
        <div class="container">
            <div class="text-end py-20">
                <p class="text-[14px] text-[#000] font-normal leading-5 font-popi">Welcome! <span class="text-[#DB4444]" v-if="user">{{ user.name }}</span></p>
            </div>
            <div class="flex">
                <div class="w-[25%]">
                    <ul class="space-y-3">
                        <li class="text-[16px] text-[#000] font-popi font-medium leading-6"><a href="">My Account</a></li>
                        <li><router-link to="/myorder">My Orders</router-link></li>
                        <li><router-link to="/wishlist">My whishlist</router-link></li>
                       <li><a class="cursor-pointer" v-if="user" @click="logout">Logout</a></li>
                    </ul>
                </div>
                <div class="w-[75%]">
                    <div class="shadow-abc px-20 py-10">
                        <h3 class="text-[20px] text-[#DB4444] font-popi leading-7 font-medium">Edit Your Profile</h3>
                        <form @submit.prevent="update" class="pt-4">
                            <div class="flex gap-x-[50px]">
                                <div class="w-1/2">
                                    <p class="text-[16px] text-[#000] font-popi leading-6 font-normal pb-2">Full Name</p>
                                    <input v-model="name" type="text" placeholder="md" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                </div>
                                <div class="w-1/2">
                                    <p class="text-[16px] text-[#000] font-popi leading-6 font-normal pb-2">Email</p>
                                    <input v-model="email" type="email" placeholder="rimel1111@gmail.com" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                </div>
                            </div>
                            <div class="flex gap-x-[50px] pt-6">
                                
                                <div class="w-full">
                                    <p class="text-[16px] text-[#000] font-popi leading-6 font-normal pb-2">Address</p>
                                    <input v-model="address" type="text" placeholder="Kingston, 5236, United State" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                </div>
                            </div>
                            <div class="flex gap-x-[50px] pt-6">
                                <div class="w-full">
                                    <p class="text-[16px] text-[#000] font-popi leading-6 font-normal pb-2">Password Change</p>
                                    <div class="space-y-3">
                                        <input v-model="current_password" type="password" placeholder="Current Passwod" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                        <strong class="text-red-500" v-if="wrongPass">{{ wrongPass }}</strong>
                                        <input v-model="password" type="password" placeholder="New Passwod" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                        <strong class="text-red-500" v-if="errors.password">{{ errors.password[0] }}</strong>
                                        <input v-model="password_confirmation" type="password" placeholder="Confirm New Passwod" class="px-4 py-3 bg-[#F5F5F5] w-full">
                                        <strong class="text-red-500" v-if="errors.password_confirmation">{{ errors.password_confirmation[0] }}</strong>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end pt-10">
                                <div class="flex space-x-20 items-baseline">
                                    <a href="" class="text-[16px] text-[#000] font-popi leading-6 font-normal">Cancel</a>
                                    <button type="submit" class="rounded-[4px] text-[16px] text-[#fff] font-popi leading-6 font-normal bg-[#DB4444] px-12 py-4">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import store from '@/store';
import axios from 'axios';
import { computed, ref, watchEffect, watch } from 'vue';
import { useRouter } from 'vue-router';
const router = useRouter()  
import useAuth from '@/composables/useAuth'
const { user, isAuthenticated, logout } = useAuth()
import Swal from "sweetalert2";


const name = ref('')
const email = ref('')
const current_password = ref('')
const password = ref('')
const password_confirmation = ref('')
const address = ref('')
const errors = ref({})
const wrongPass = ref('')
const successMsg = ref('')

watchEffect(() => {
    if (user.value) {
        name.value = user.value.name || ''
        email.value = user.value.email || ''
        address.value = user.value.address || ''
    }
})

const update = () => {
    axios.post(`http://127.0.0.1:8000/api/customer/update/${user.value.id}`, {
        name:name.value,
        email:email.value,
        address: address.value,
        current_password:current_password.value,
        password:password.value,
        password_confirmation:password_confirmation.value,
    })
    .then(response => {
        if (response.data.passError) {
            wrongPass.value = response.data.passError
        }
        else {
            successMsg.value = response.data.success
            const Toast = Swal.mixin({
                toast: true,
                position: "bottom-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "success",
                title: successMsg.value
            });

            user.value.name = name.value
            user.value.email = email.value
            user.value.address = address.value
        }
    })
    .catch(error => {
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors  
        } 

        watch(password, () => {
            if (errors.value.password) delete errors.value.password
        })
        watch(current_password, () => {
            if (errors.value.current_password) delete errors.value.current_password
        })
        watch(password_confirmation, () => {
            if (errors.value.password_confirmation) delete errors.value.password_confirmation
        })
        
    })


    
}


</script>