<template>
    <section>
        <div class="container">
            <div v-if="loading" class="py-[300px]">
                <div class='flex items-center justify-center '>
                    <button type="button" class="bg-indigo-400 h-max w-max rounded-lg text-white font-bold hover:bg-indigo-300 hover:cursor-not-allowed duration-[500ms,800ms]" disabled>
                        <div class="flex items-center justify-center m-[10px]"> 
                            <div class="h-5 w-5 border-t-transparent border-solid animate-spin rounded-full border-white border-4"></div>
                            <div class="ml-2">Order Processing... </div>
                        </div>
                    </button>
                </div>
            </div>
            <div v-else class="flex justify-end pt-15 pb-[140px] gap-x-[140px] items-center">
                <div class="w-40%">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[50%]">
                    <h3 class="font-poppins text-[36px] text-[#000000] font-medium leading-7 pb-6">Reset Your Password</h3>
                    <form @submit.prevent="password_reset" class="flex flex-col gap-y-10 pt-12">
                        <div>
                            <input v-model="password" type="password" placeholder="New Password" class="border-b border-[rgba(0,0,0,0.41)] w-full pb-2 font-poppins text-[16px] text-[rgba(0,0,0,0.41)] font-normal leading-6 outline-0">
                             <strong class="text-red-500" v-if="errors.password">{{ errors.password[0] }}</strong>
                        </div>
                        <div>
                            <input v-model="password_confirmation" type="password" placeholder="Confirm Password" class="border-b border-[rgba(0,0,0,0.41)] w-full pb-2 font-poppins text-[16px] text-[rgba(0,0,0,0.41)] font-normal leading-6 outline-0">
                             <strong class="text-red-500" v-if="errors.password_confirmation">{{ errors.password_confirmation[0] }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-[#DB4444] py-4 px-12 text-[#fafafa] text-[16px] font-medium font-poppins leading-6 rounded-[4px]">Reset Password</button>
                            <router-link to="/login" class="font-poppins text-[16px] text-[#DB4444] font-normal leading-6">Login</router-link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>


<script setup>
import reg from '@/assets/images/reg-image.png'
import axios from 'axios'
import store from '@/store'
import { useRouter } from 'vue-router'
import { useRoute } from 'vue-router'
const router = useRouter()
const route = useRoute()
import Swal from "sweetalert2";

import { ref, watch } from 'vue'

const password = ref('')
const password_confirmation = ref('')
const errors = ref({})
const token = route.params.token
const loading = ref('')

const password_reset = () => {
        loading.value = true
        axios.post('http://127.0.0.1:8000/api/password/reset', {
            password:password.value,
            password_confirmation:password_confirmation.value,
            token:token,
        })
        .then(response => {
            if (response.data.success) {
                loading.value = false
                Swal.fire({
                    position: "bottom-end",
                    icon: "success",
                    title: response.data.success,
                    showConfirmButton: false,
                    timer: 1500
                });
            }
            else {
                loading.value = false
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: response.data.expired,
                });
            }
            
        })
        .catch(error => {
            if (error.response?.data?.errors) {
                errors.value = error.response.data.errors
            }        
        })
}

watch(password, () => {
    if (errors.value.password) delete errors.value.password;
})
watch(password_confirmation, () => {
    if (errors.value.password_confirmation) delete errors.value.password_confirmation;
})


    
</script> 
