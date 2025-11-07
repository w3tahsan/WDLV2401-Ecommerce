<template>

    <Nav></Nav>
    <router-view></router-view>
    <Footer></Footer>
</template>

<script setup>
import Nav from '../src/components/Nav.vue'
import Footer from '../src/components/Footer.vue'

import store from './store';
import { onMounted } from 'vue';
import axios from 'axios';
onMounted(() => {
    const token = store.state.token
    if (token) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
        store.dispatch('FetchUser')
    }
})
onMounted(() => {
    store.dispatch('getCategories')
})
onMounted(() => {
    store.dispatch('getNewProducts')
})
onMounted(() => {
    store.dispatch('getAllProducts')
})
onMounted(() => {
    store.dispatch('get_colors')
})


</script>