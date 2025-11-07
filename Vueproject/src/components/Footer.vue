<template>
    <footer class="bg-[#000] py-[80px]">
        <div class="container">
            <div class="flex gap-2">
                <div class="w-[20%]">
                    <img :src="f_logo" alt="">
                    <h3 class="py-6 text-[#FAFAFA] text-[20px] font-popi leading-[28px] font-medium">Subscribe</h3>
                    <p class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Get 10% off your first order</p>
                </div>
                <div class="w-[20%]">
                    <h3 class="text-[#FAFAFA] text-[20px] font-popi leading-[28px] font-medium pb-6">Support</h3>
                    <div class="flex flex-col gap-y-4">
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">111 Bijoy sarani, Dhaka,  DH 1515, Bangladesh.</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">exclusive@gmail.com</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">+88015-88888-9999</a>
                    </div>
                </div>
                <div class="w-[20%]">
                    <h3 class="text-[#FAFAFA] text-[20px] font-popi leading-[28px] font-medium pb-6">Account</h3>
                    <div class="flex flex-col gap-y-4">
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">My Account</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Login/Register</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Cart</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Wishlist</a>
                    </div>
                </div>
                <div class="w-[20%]">
                    <h3 class="text-[#FAFAFA] text-[20px] font-popi leading-[28px] font-medium pb-6">Quick Link</h3>
                    <div class="flex flex-col gap-y-4">
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Privacy Policy</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Terms Of Use</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">FAQ</a>
                        <a href="" class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Contact</a>
                    </div>
                </div>
                <div class="w-[20%]">
                    <h3 class="text-[#FAFAFA] text-[20px] font-popi leading-[28px] font-medium pb-6">Download App</h3>
                    <div class="flex items-center">
                        <div>
                            <img :src="qr" alt="">
                        </div>
                        <div class="pl-2">
                            <a href="" class="inline-block">
                                <img :src="playstore" alt="">
                            </a>
                            <a href="">
                                <img :src="appstore" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="flex gap-x-4 pt-6">
                        <a href="" class="text-[24px] text-[#fff]">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="" class="text-[24px] text-[#fff]">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="" class="text-[24px] text-[#fff]">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="" class="text-[24px] text-[#fff]">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <section class="bg-[#000] pt-4 pb-6 border-t-[1px] border-[#e5e7e9] ">
        <div class="copyright text-center">
            <p class="text-[16px] text-[#FAFAFA] font-normal leading-[24px]">Copyright Rimel 2022. All right reserved</p>
        </div>
    </section>
</template>

<script setup>
    import f_logo from '@/assets/images/f-logo.png'
    import qr from '@/assets/images/qr.png'
    import playstore from '@/assets/images/GooglePlay.png'
    import appstore from '@/assets/images/appstore.png'
</script>