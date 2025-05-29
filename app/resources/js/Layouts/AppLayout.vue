<script setup>
import { ref } from 'vue';
import AppHeader from '../components/organisms/AppHeader.vue';
import AppAside from '../components/organisms/AppAside.vue';
import { defineProps } from 'vue';

const isAsideOpen = ref(false)

defineProps({
    categories: Array
})

</script>

<template>
    <AppHeader @toggle-menu="isAsideOpen = !isAsideOpen" :menu-open="isAsideOpen"/>
    <AppAside :categories="categories" :open="isAsideOpen" @close="isAsideOpen = false"></AppAside>
    <main class="container">
       <slot></slot>
    </main>
</template>

<style lang="scss" scoped>

</style>
