<template>
    <section class="py-20">
        <div class="container">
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
                    <div class="flex flex-col">
                <div class="-m-1.5 overflow-x-auto">
                    <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                        <thead>
                            <tr>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Order ID</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Total</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Order Date</th>
                            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Status</th>
                            <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="order in myorders" :key="order.id" class="odd:bg-white even:bg-gray-100 dark:odd:bg-neutral-900 dark:even:bg-neutral-800">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">{{ order.order_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ order.total }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ formatDate(order.created_at) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">{{ getStatusText(order.status) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                <button type="button" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-blue-600 hover:text-blue-800 focus:outline-hidden focus:text-blue-800 disabled:opacity-50 disabled:pointer-events-none dark:text-blue-500 dark:hover:text-blue-400 dark:focus:text-blue-400"  @click="invoice(order.order_id)">Download Invoice</button>
                            </td>
                            </tr>

                            
                        </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            </div>
                </div>
            </div>
            
        </div>
    </section>
</template>

<script setup>
import store from '@/store';
import moment from 'moment';
import axios from 'axios';
import { computed, ref, watchEffect, watch } from 'vue';
import { useRouter } from 'vue-router';
const router = useRouter()  
import useAuth from '@/composables/useAuth'
const { user, isAuthenticated, logout } = useAuth()

watch(user, (newUser) => {
    store.dispatch('get_myorder', newUser.id)
})
const myorders = computed(() => store.getters.myorder)

const getStatusText = (status) => {
  switch (status) {
    case 0:
      return 'Pending';
    case 1:
      return 'Processing';
    case 2:
      return 'Shipped';
    case 3:
      return 'Delivered';
    case 4:
      return 'Cancelled';
    default:
      return 'Unknown';
  }
};

const formatDate = ((value) => {
  if (value) {
    return moment(String (value)).fromNow()
  }
  return ''
})
// Download Invoice
const invoice = async (orderId) => {
    try {
        const response = await axios.get(`http://127.0.0.1:8000/api/invoice/downlaod/${orderId}`, {
            responseType: 'blob', // important for binary files
        });

        // Create a temporary URL and trigger download
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `invoice-${orderId}.pdf`);
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.error("Error downloading invoice:", error);
    }
};


</script>