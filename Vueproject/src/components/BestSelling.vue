<template>
    <section class="pt-[120px]">
        <div class="container">
            <div class="w-full pb-15 flex justify-between">
                <h3 class="font-inter text-[36px] leading-[48px] text-[#000] font-semibold">Best Selling Products</h3>
                <a href="" class="bg-[#DB4444] py-4 px-12 rounded-[4px] text-[#FAFAFA] font-popi text-[16px] leading-6 font-medium">View All Products</a>
            </div>
            <div class="flex gap-x-7">
                <div v-for="(newArrival, index) in 4" :key="index" class="w-1/4">
                    <div class="bg-[#F5F5F5] relative py-9 flex items-center justify-center rounded-[4px]">
                        <img :src="newarrival" alt="">
                        <div class="bg-[#DB4444] py-1 px-3 text-[12px] text-[#FAFAFA] font-popi font-normal leading-4 rounded-[4px] absolute top-3 left-3">
                            -40%
                        </div>
                    </div>
                    <div>
                        <h3 class="text-[#000000] text-[16px] font-popi font-medium leading-6 pb-2 pt-4">HAVIT HV-G92 Gamepad</h3>
                        <p  class="space-x-3"><span class="text-[#DB4444] text-[16px] font-popi font-medium leading-6">$120</span> <del class="text-[rgba(0,0,0,0.5)] text-[16px] font-popi font-medium leading-6">$160</del></p>
                        <div class="flex gap-x-3 pt-2">
                            <div class="space-x-1">
                                <i v-for="star in 5" class="fa-solid fa-star text-[#FFAD33]"></i>
                            </div>
                            <div>
                                <span class="text-[rgba(0,0,0,0.5)] text-[14px] font-popi font-medium">(88)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
    import newarrival from '@/assets/images/newarrival.png'
</script>