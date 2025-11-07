<template>
    <section class="pt-[120px]">
        <div class="container border-b-1 border-[rgba(0,0,0,0.3)]">
            <div class="w-full pb-7 flex justify-between">
                <h3 class="font-inter text-[36px] leading-[48px] text-[#000] font-semibold">{{ title }}</h3>
                <a :class="className2" href="" class="bg-[#DB4444] py-4 px-12 rounded-[4px] text-[#FAFAFA] font-popi text-[16px] leading-6 font-medium">View All Products</a>
            </div>
            <div class="flex gap-x-7 pb-30">
                <div v-for="newproduct in items" :key="newproduct.id" class="w-1/4">
                    <div class="bg-[#F5F5F5] relative py-9 flex items-center justify-center rounded-[4px]">
                        <img :src="`http://127.0.0.1:8000/uploads/product/preview/${newproduct.preview}`" alt="">
                        <div v-if="newproduct.discount" class="bg-[#DB4444] py-1 px-3 text-[12px] text-[#FAFAFA] font-popi font-normal leading-4 rounded-[4px] absolute top-3 left-3">
                            -{{ newproduct.discount }}%
                        </div>
                    </div>
                    <div>
                        <h3 class="text-[#000000] text-[16px] font-popi font-medium leading-6 pb-2 pt-4">{{ newproduct.product_name }}</h3>
                        <p v-if="newproduct.rel_to_inventories" class="space-x-3">
                            <span class="text-[#DB4444] text-[16px] font-popi font-medium leading-6">${{ newproduct.rel_to_inventories[0].discount_price }}</span> 
                            <del v-if="newproduct.discount" class="text-[rgba(0,0,0,0.5)] text-[16px] font-popi font-medium leading-6"> ${{ newproduct.rel_to_inventories[0].price }}</del>
                            </p>
                        <div class="flex gap-x-3 pt-2">
                            <div class="space-x-1">
                                <i v-for="star in 5" :key="star" class="fa-solid fa-star text-[#FFAD33]"></i>
                            </div>
                            <div>
                                <span class="text-[rgba(0,0,0,0.5)] text-[14px] font-popi font-medium">(88)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full text-center" :class="className1">
                <a href="" class="bg-[#DB4444] py-4 px-12 rounded-[4px] text-[#FAFAFA] font-popi text-[16px] leading-6 font-medium">View All Products</a>
            </div>
        </div>
    </section>
</template>

<script setup>
    import newarrival from '@/assets/images/newarrival.png'

    defineProps({
        title: String,
        items: Array,
        className1:String,
        className2: String,
    })

</script>