<template>
    <section class="pt-[110px] pb-15">
        <div class="container">
            <!-- <div v-if="loading" class="animate-pulse space-y-4">
                <div class="h-6 bg-gray-200 rounded w-3/4"></div>
                <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                <div class="h-6 bg-gray-300 rounded w-1/3"></div>
                <div class="h-20 bg-gray-100 rounded w-full"></div>
            </div> -->
            <div>
                <div class="flex gap-x-15">
                    <div class="w-[60%]">
                        <div class="flex gap-x-7">
                            <div class="w-[23%] space-y-4">
                                <div v-for="gallery in product_details.galleries" :key="gallery.id"
                                    class="bg-[#F5F5F5] flex justify-center">
                                    <img :src="`http://127.0.0.1:8000/uploads/product/thumbnails/${gallery.thumb}`"
                                        alt="" @click="selectedPreview = `http://127.0.0.1:8000/uploads/product/thumbnails/${gallery.thumb}`">
                                </div>
                            </div>
                            <div class="w-[70%]">
                                <div class="bg-[#F5F5F5] flex justify-center">
                                    <img :src="selectedPreview"
                                        alt="">
                                </div>
                            </div>
                        </div>
                        
                        <div v-html="product_details.long_desp" class="description pt-[90px]">

                        </div>
                        <div class="pt-10">
                            <h4 class="text-[#111827] text-[24px] font-semibold font-popi leading-8 pb-4 pt-4">Keywords
                            </h4>

                            <div class="flex gap-x-2">
                                <a v-for="tag in tags" :key="tag.id" href=""
                                    class="border-1 border-[#E5E7EB] rounded-[25px] flex px-4 py-2 space-x-1 items-center">
                                    <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82722 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76472 8.45739 5.53432 8.8485 5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42145 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                            stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    <span>{{ tag.tag_name }}</span>
                                </a>
                                
                            </div>
                        </div>
                    </div>
                    
                    <div class="w-[40%]">
                        <form @submit.prevent="cart">
                        <div class="pb-6">
                            <h3 class="text-[#000000] text-[24px] font-inter font-semibold leading-6">{{
                                product_details.product_name }}</h3>
                            <div class="flex gap-x-3 pt-4 pb-4">
                                <div class="space-x-1">
                                    <i v-for="star in 5" :key="star" class="fa-solid fa-star text-[#FFAD33]"></i>
                                </div>
                                <div>
                                    <span class="text-[rgba(0,0,0,0.5)] text-[14px] font-popi font-medium">(150
                                        Reviews)</span>
                                </div>
                            </div>
                            <h3 v-if="product_details.rel_to_inventories"
                                class="text-[#000000] text-[24px] font-inter font-normal leading-6">${{ selectedInventory && selectedInventory.discount_price ? + selectedInventory.discount_price : product_details.rel_to_inventories[0].discount_price }}</h3>

                            <p class="text-[#000000] text-[14px] font-inter font-normal leading-5 pt-6 pr-20">{{
                                product_details.short_desp }}</p>
                        </div>
                        <hr class="border-[rgba(0,0,0,0.51)]">

                        <div v-if="product_details.rel_to_inventories" class="colors flex gap-x-6 pt-6 items-center">
                            <div v-if="product_details.rel_to_inventories[0].rel_to_color.color_name != 'NA'">
                                <h4 class="text-[20px] text-[#000000] font-inter font-normal leading-5">Colours:</h4>
                            </div>
                            <div class="flex space-x-2" v-if="product_details.rel_to_inventories[0].rel_to_color.color_name != 'NA'">
                                <label v-for="color in uniqueColors" :key="color.id" class="no-color">
                                    <input v-if="color.rel_to_color.color_name != 'NA'" v-model="selectedColor" :value="color.rel_to_color.id" type="radio" name="color"
                                        :style="{'background':color.rel_to_color.color_code}">
                                    <span v-else>NA</span>
                                </label>
                            </div>
                        </div>
                        <div class="mt-2">
                            <strong class="text-red-500 " v-if="errors.color_id">{{ errors.color_id[0] }}</strong>
                        </div>
                        <div v-if="product_details.rel_to_inventories" class="sizes flex gap-x-6 pt-6 items-center"
                            ref="sizes">
                            <div>
                                <h4 class="text-[20px] text-[#000000] font-inter font-normal leading-5">Sizes:</h4>
                            </div>
                            <div class="flex space-x-2">
                                <label v-for="size in uniqueSizes" :key="size.id" class="relative">
                                    <input v-model="selectedSize" :value="size.rel_to_size.id" type="radio" name="size">
                                    <span
                                        class="z-[1] absolute top-[50%] left-[50%] -translate-[50%] font-inter text-[14px] text-[#000]">{{
                                        size.rel_to_size.size_name }}</span>
                                </label>
                            </div>
                        </div>
                        <div class="mt-2">
                            <strong class="text-red-500 " v-if="errors.size_id">{{ errors.size_id[0] }}</strong>
                        </div>
                        <div class="flex pt-6 gap-x-4">
                            <div class="quantity w-[40%]">
                                <div class="flex items-center">
                                    <button @click="decrement" type="button"
                                        class="border-1 px-3 py-2 border-[rgba(0,0,0,0.5)] rounded-s-lg hover:bg-[#DB4444] hover:text-white">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                    <input :value="count" type="text"
                                        class="border-y text-center px-3 py-2 border-[rgba(0,0,0,0.5)] w-full">
                                    <button type="button" @click="increment"
                                        class="text-[#000] px-3 py-2 rounded-e-lg border-1 border-[rgba(0,0,0,0.5)] hover:bg-[#DB4444] hover:text-white">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="w-[60%] flex gap-x-3">
                                <button type="submit"
                                    class="bg-[#DB4444] px-12 py-2 text-white text-[16px] font-normal font-popi leading-6 rounded-[4px]">
                                    Add to Cart
                                </button>
                                <button
                                    class="border-1 border-[rgba(0,0,0,0.5)] px-3 py-2 text-[#000] text-[16px] font-normal font-popi leading-6 rounded-[4px]">
                                    <i class="fa-regular fa-heart"></i>
                                </button>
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
import { ref, onMounted, computed, watch } from 'vue'
import { useStore } from 'vuex'
import { useRoute } from 'vue-router'
import axios from 'axios'
import Swal from "sweetalert2";

const store = useStore()
const router = useRoute()

const product_details = computed(() => store.getters.product_details);
const tags = computed(() => store.getters.tags);
const user = computed(() => store.getters.user)


// onMounted(async () => {
//     const productId = router.params.id
//     const savedProduct = JSON.parse(localStorage.getItem('product_details'));

//     if (savedProduct && savedProduct.id === productId) {
//         store.commit('set_product_details', savedProduct)
//     }
//     else {
//         const response = await store.dispatch('Get_details', productId);
//         if (response) {
//             localStorage.setItem('product_details', JSON.stringify(response));
//         }
//     }
// })

onMounted(async () => {
    const productId = router.params.id
    await store.dispatch('Get_details', productId)
    if (product_details.value.rel_to_inventories) {
        const defaultSize = product_details.value.rel_to_inventories.find(
            (item)=> item.rel_to_size?.size_name == 'NA'
        )
        if (defaultSize) {
            selectedSize.value = defaultSize.rel_to_size.id
        }
    }
    if (product_details.value.rel_to_inventories) {
        const defaultColor = product_details.value.rel_to_inventories.find(
            (item)=> item.rel_to_color?.color_name == 'NA'
        )
        if (defaultColor) {
            selectedColor.value = defaultColor.rel_to_color.id
        }
    }
});

const selectedPreview = ref('');
watch(product_details, (val) => {
  if (val && val.preview) {
    selectedPreview.value = `http://127.0.0.1:8000/uploads/product/preview/${val.preview}`;
  }
}, { immediate: true });


const uniqueColors = computed(() => {
    const seen = new Set();
    return product_details.value.rel_to_inventories.filter(item => {
        const id = item.rel_to_color.id
        if (seen.has(id)) return false;
        seen.add(id)
        return true;
    })
})

// const uniqueSizes = computed(() => {
//     const seen = new Set();
//     return product_details.value.rel_to_inventories.filter(item => {
//         const id = item.rel_to_size.id
//         if (seen.has(id)) return false;
//         seen.add(id)
//         return true;
//     })
// })


const defaultSize = computed(() => {
    const seen = new Set()
    return product_details.value.rel_to_inventories.filter(item => {
        const sizeId = item.rel_to_size.id;
        if (!sizeId || seen.has(sizeId)) return false;
        seen.add(sizeId)
        return true
    })
})

const uniqueSizes = computed(() => {
    if (!selectedColor.value) {
        return defaultSize.value
    }

    const seen = new Set()
    return product_details.value.rel_to_inventories.filter(item => {
        if (item.color_id !== selectedColor.value) return false;
        const sizeId = item.rel_to_size?.id
        if (seen.has(sizeId)) return false;
        seen.add(sizeId)
        return true
    })
})


const selectedColor = ref(null);
const selectedSize = ref(null);

const selectedInventory = computed(() => {
  const inventories = product_details.value.rel_to_inventories;

  if (!inventories) return null;

  const hasColors = inventories.some(inv => inv.color_id != null);
  const hasSizes = inventories.some(inv => inv.size_id != null);

  // Match both if available
  if (hasColors && hasSizes && selectedColor.value && selectedSize.value) {
    return inventories.find(inv =>
      inv.color_id === selectedColor.value &&
      inv.size_id === selectedSize.value
    );
  }

  // Match color only
  if (hasColors && selectedColor.value) {
    return inventories.find(inv => inv.color_id === selectedColor.value);
  }

  // Match size only
  if (hasSizes && selectedSize.value) {
    return inventories.find(inv => inv.size_id === selectedSize.value);
  }

  // Default fallback (no variants)
  return inventories[0] || null;
});

watch([selectedColor, selectedSize], () => {
  console.log('Selected Color:', selectedColor.value);
  console.log('Selected Size:', selectedSize.value);
  console.log('Matched Inventory:', selectedInventory.value);
});



const count = ref(1)

const increment = () => {
    count.value++
}
const decrement = () => {
    if (count.value > 1) {
        count.value--
    }
}


const customer_id = ref('')
const product_id = ref('')
const color_id = ref('')
const size_id = ref('')
const quantity = ref('')
const errors = ref({})


const cart = () => {
    axios.post('http://127.0.0.1:8000/api/add/cart', {
        customer_id: user.value.id,
        product_id: product_details.value.id,
        color_id:selectedColor.value,
        size_id: selectedSize.value,
        quantity:count.value
    })
    .then(response => {
        Swal.fire({
        position: "bottom-end",
        icon: "success",
        title: response.data.success,
        showConfirmButton: false,
        timer: 1500
        });
        store.dispatch('get_carts', user.value.id)
    })
    .catch(error => {
        errors.value = error.response.data.errors
    })
}

watch(selectedColor, () => {
    if (errors.value.color_id) delete errors.value.color_id;
})
watch(selectedSize, () => {
    if (errors.value.size_id) delete errors.value.size_id;
})


</script>

<style scoped>
    .colors input[type="radio"]{
        margin: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: grid;
        place-content: center;
        appearance: none;
    }
    .colors input[type="radio"]::before{
        content: '';
        width: 17px;
        height: 17px;
        border-radius: 50%;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        background:#A0BCE0;
        border: 2px solid #fff;
    }
    .colors input[type="radio"]:checked:before{
        transform: scale(1);
    }

    .sizes input[type="radio"]{
        margin: 0;
        width: 32px;
        height: 32px;
        border-radius: 4px;
        display: grid;
        place-content: center;
        appearance: none;
        border: 1px solid #000;
    }
    .sizes input[type="radio"]:checked{
        border-color: #000;
        background:#DB4444;
        border-color: #DB4444;
    }
    .sizes input[type="radio"]:checked+span{
        color: #fff;
    }

    input:focus{
         border: 1px solid #000;
    }
    button:focus{
         border: 1px solid #DB4444;
    }

</style>