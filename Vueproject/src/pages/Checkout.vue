<template>
    
    <section class="py-[180px]">
        <div class="container">
            <div v-if="loading">
                <div class='flex items-center justify-center '>
                <button type="button" class="bg-indigo-400 h-max w-max rounded-lg text-white font-bold hover:bg-indigo-300 hover:cursor-not-allowed duration-[500ms,800ms]" disabled>
                    <div class="flex items-center justify-center m-[10px]"> 
                        <div class="h-5 w-5 border-t-transparent border-solid animate-spin rounded-full border-white border-4"></div>
                        <div class="ml-2">Order Processing... </div>
                    </div>
                </button>
            </div>
            </div>
            <div v-else>
                <div class="pb-12">
                    <h3 class="text-[36px] text-[#000] font-inter leading-9 font-medium">Billing Details</h3>
                </div>
                <form @submit.prevent="checkout">
                <div class="flex gap-x-[170px]">
                    <div class="w-[40%]">
                        <form action="">
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">First
                                    Name <sup class="text-[#DB4444]">*</sup></p>
                                <input type="text" v-model="user.name" class="w-full bg-[#F5F5F5] py-4 px-4" >
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">Company
                                    Name</p>
                                <input v-model="company" type="text" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">Street
                                    Address<sup class="text-[#DB4444]">*</sup></p>
                                <input v-model="street_address" type="text" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">
                                    Apartment, floor, etc. (optional)</p>
                                <input v-model="apartment" type="text" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">
                                    Town/City<sup class="text-[#DB4444]">*</sup></p>
                                <input v-model="city" type="text" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">Phone
                                    Number<sup class="text-[#DB4444]">*</sup></p>
                                <input v-model="phone" type="text" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                            <div class="pb-8">
                                <p class="pb-2 text-[rgba(0,0,0,0.4)] text-[16px] font-popi leading-6 font-normal">Email
                                    Address<sup class="text-[#DB4444]">*</sup></p>
                                <input v-model="user.email" type="email" class="w-full bg-[#F5F5F5] py-4 px-4">
                            </div>
                        </form>
                    </div>
                    <div class="w-[60%]">
                        <div class="flex justify-between items-center pb-8" v-for="cart in carts" :key="cart.id">
                            <div class="flex items-center space-x-6">
                                <img width="40"
                                    :src="`http://127.0.0.1:8000/uploads/product/preview/${cart.rel_to_product.preview}`"
                                    alt="">
                                <span>{{ cart.rel_to_product.product_name }}</span>
                            </div>
                            <div>
                                <span>&#2547;{{ cart.inventory.discount_price }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pb-4 mb-4 border-b border-[#000]">
                            <div class="flex items-center space-x-6">
                                <span>Subtotal:</span>
                            </div>
                            <div>
                                <span>&#2547;{{ subtotal }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pb-4 mb-4 border-b border-[#000]">
                            <div class="flex items-center space-x-6">
                                <span>Shipping:</span>
                            </div>
                            <div>
                                <span>Free</span>
                            </div>
                        </div>
                        <div v-if="discount" class="flex justify-between items-center pb-4 mb-4 border-b border-[#000]">
                            <div class="flex items-center space-x-6">
                                <span>Discount:</span>
                            </div>
                            <div>
                                <span>&#2547;{{ discount }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pb-4 mb-4 border-b border-[#000]">
                            <div class="flex items-center space-x-6">
                                <span>Total:</span>
                            </div>
                            <div>
                                <span>&#2547;{{ subtotal - discount}}</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-y-8 pt-8">
                            <div class="payment">
                                <label for="method1">
                                    <div class="flex gap-x-4 items-center">
                                        <input v-model="payment_method" type="radio" id="method1" name="payment_method" value="Stripe">
                                        <span>Stripe</span>
                                    </div>
                                </label>
                            </div>
                            <div class="payment">
                                <label for="method2">
                                    <div class="flex gap-x-4 items-center">
                                        <input v-model="payment_method" type="radio" id="method2" name="payment_method" value="SSL">
                                        <span>SSLCOMMERZ</span>
                                    </div>
                                </label>
                            </div>
                            <div class="payment">
                                <label for="method3">
                                    <div class="flex gap-x-4 items-center">
                                        <input v-model="payment_method" type="radio" id="method3" name="payment_method" value="COD">
                                        <span>Cash On Delivery</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="pt-8">
                            <form @submit.prevent="coupon_apply">
                                <div class="flex gap-x-4">
                                    <input type="text" v-model="coupon" placeholder="Coupon Code"
                                        class="text-[#000] grow px-6 border-1 border-[#000] py-4 text-[16px] font-popi leading-6 font-medium rounded-[4px]">
                                    <button type="submit"
                                        class="px-12 py-4 bg-[#DB4444] text-[#FAFAFA] text-[16px] font-popi leading-6 font-medium rounded-[4px]">Apply
                                        Coupon</button>
                                </div>
                            </form>
                        </div>
                        <div v-if="coupon_err" class="my-2">
                            <strong class="text-red-500">{{ coupon_err }}</strong>
                        </div>
                        <div class="pt-8">
                            <button
                                class="px-12 py-4 bg-[#DB4444] text-[#FAFAFA] text-[16px] font-popi leading-6 font-medium rounded-[4px]">Place
                                Order</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </section>
</template>

<script setup>
    import { ref, computed, watch } from 'vue'
    import { useStore } from 'vuex'
    import useAuth from '@/composables/useAuth'
    import axios from 'axios'
    const store = useStore()

    import { useRouter } from 'vue-router'
    const router = useRouter()


    const { user, isAuthenticated, logout } = useAuth()

    watch(user, (newUser) => {
        store.dispatch('get_carts', newUser.id)
    })
    const carts = computed(() => store.getters.carts)

    const totalCart = computed(() => {
        return carts.value.length
    })
    const subtotal = computed(() => 
        carts.value.reduce((acc, cart) => acc + cart.inventory.discount_price * cart.quantity,0) 
)

const coupon = ref('');
const coupon_err = ref('')
const discount = ref('')



const coupon_apply = () => {
    axios.post('http://127.0.0.1:8000/api/coupon/apply', {
        coupon: coupon.value
    })
    .then(response => {
        if (response.data.coupon_err) {
            coupon_err.value = response.data.coupon_err
        }
        else {
            if (response.data?.type == 1) {
                discount.value = subtotal.value*response.data.discount/100
            }
            else {
                discount.value = response.data.discount
            }
        }
    })
    .catch(error => {
        console.log(error);
    })
}
const loading = ref('')
const payment_method = ref('')
const name = ref('')
const company = ref('')
const street_address = ref('')
const apartment = ref('')
const city = ref('')
const phone = ref('')
const email = ref('')
const checkout = () => {
    loading.value = true
    axios.post('http://127.0.0.1:8000/api/checkout', {
        customer_id:user.value.id,
        sub_total:subtotal.value,
        total: subtotal.value - discount.value,
        discount: discount.value,
        coupon: coupon.value,
        payment_method: payment_method.value,
        name:user.value.name,
        company:company.value,
        street_address:street_address.value,
        apartment:apartment.value,
        city:city.value,
        phone:phone.value,
        email:user.value.email,
    })
    .then(response => {
        if (response.data.success) {
            loading.value = false
            router.push('/Ordersuccess')
        }
        else if(response.data.redirect){
            window.location.href = response.data.redirect;
        }
        
    })
    .catch(error => {
        console.log(error);
    })
}


</script>
<style scoped>
    input:focus{
        border: none!important;
    }
     input[type="radio"]{
        margin: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: grid;
        place-content: center;
        appearance: none;
        border: 1px solid #000;
    }
    input[type="radio"]::before{
        content: '';
        width: 17px;
        height: 17px;
        border-radius: 50%;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        background:#000;
        border: 2px solid #fff;
    }
    input[type="radio"]:checked:before{
        transform: scale(1);
    }
    .payment input:focus {
        border: 1px solid #000!important;
    }

</style>