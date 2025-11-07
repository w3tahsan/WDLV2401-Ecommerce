<template>
    <section>
        <div class="container">
            <div v-if="loading" class="py-[300px]">
                <div class='flex items-center justify-center '>
                    <button type="button" class="bg-indigo-400 h-max w-max rounded-lg text-white font-bold hover:bg-indigo-300 hover:cursor-not-allowed duration-[500ms,800ms]" disabled>
                        <div class="flex items-center justify-center m-[10px]"> 
                            <div class="h-5 w-5 border-t-transparent border-solid animate-spin rounded-full border-white border-4"></div>
                            <div class="ml-2">Wait for Sending Request... </div>
                        </div>
                    </button>
                </div>
            </div>
            <div v-else class="flex justify-end pt-15 pb-[140px] gap-x-[140px] items-center">
                <div class="w-50%">
                    <img :src="reg" alt="">
                </div>
                <div class="w-[50%]">
                    <h3 class="font-poppins text-[36px] text-[#000000] font-medium leading-10 pb-6">Request For Password Reset</h3>

                    <form @submit.prevent="send_request" class="flex flex-col gap-y-10 pt-12">
                        
                        <div>
                            <input v-model="email" type="email" placeholder="Email" class="border-b border-[rgba(0,0,0,0.41)] w-full pb-2 font-poppins text-[16px] text-[rgba(0,0,0,0.41)] font-normal leading-6 outline-0">
                            <strong class="text-red-500" v-if="errors.email">{{ errors.email[0] }}</strong>
                            <strong class="text-red-500" v-if="notexist">{{ notexist }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-[#DB4444] py-4 px-12 text-[#fafafa] text-[16px] font-medium font-poppins leading-6 rounded-[4px]">Send Request</button>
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
const router = useRouter()
import Swal from "sweetalert2";

import { ref, watch } from 'vue'

const email = ref('')
const errors = ref({})
const notexist = ref('')
const loading = ref('')

const send_request = () => {
        loading.value = true
        axios.post('http://127.0.0.1:8000/api/forgot/password', {
            email:email.value,
        })
        .then(response => {
        if (response.data.notexist) {
            notexist.value = response.data.notexist
        }
        else {
            loading.value = false,
             Swal.fire({
                position: "bottom-end",
                icon: "success",
                title: response.data.success,
                showConfirmButton: false,
                timer: 1500
            });
        }    
            
        })
        .catch(error => {
            if (error.response?.data?.errors) {
                errors.value = error.response.data.errors
            }        
        })
}

watch(email, () => {
    if (errors.value.email) delete errors.value.email;
})
watch(email, () => {
    if (notexist.value) notexist.value = '';
})

    
</script> 
