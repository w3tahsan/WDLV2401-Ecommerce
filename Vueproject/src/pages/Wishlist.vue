<template>
    <section class="py-20">
        <div class="container">
            <div class="div pb-15">
                <p class="text-[20px] leading-6 font-normal text-[#000] font-popi">Wishlist (4)</p>
            </div>
            <div class="flex gap-x-7 gap-y-15 flex-wrap">
                <div v-for="(product, index) in products" :key="index" class="w-[23.2%]">
                    <div class="bg-[#F5F5F5] relative py-9 flex items-center justify-center rounded-[4px]">
                        <img :src="product.thumbnail" alt="">
                        <div
                            class="bg-[#DB4444] py-1 px-3 text-[12px] text-[#FAFAFA] font-popi font-normal leading-4 rounded-[4px] absolute top-3 left-3">
                            -40%
                        </div>
                        <div class="absolute top-3 right-3">
                            <i class="fa-regular fa-trash-can w-[34px] h-[34px] bg-[#fff] rounded-full text-center !leading-[34px]"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-[#000000] text-[16px] font-popi font-medium leading-6 pb-2 pt-4">{{
                            product.title }}</h3>
                        <p class="space-x-3"><span
                                class="text-[#DB4444] text-[16px] font-popi font-medium leading-6">$120</span> <del
                                class="text-[rgba(0,0,0,0.5)] text-[16px] font-popi font-medium leading-6">$160</del>
                        </p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
    import { onMounted, ref } from 'vue'

        const products = ref([''])

        const currentPage = ref(1);
        const itemperPage = 4

        onMounted(async () => {
            const response = await fetch('https://dummyjson.com/products?limit=4')
            const data = await response.json()
            const allproducts = data.products
            products.value = allproducts.map((item) => item)
        })

</script>