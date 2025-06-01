<script setup>
import { ref } from 'vue';
import AppHeader from '../components/organisms/AppHeader.vue';
import AppAside from '../components/organisms/AppAside.vue';
import { defineProps } from 'vue';
import AppFooter from '../components/organisms/AppFooter.vue';

const isAsideOpen = ref(false)

defineProps({
    categories: Array
})

</script>

<template>
    <AppHeader @toggle-menu="isAsideOpen = !isAsideOpen" :menu-open="isAsideOpen" />
    <main class="container">
        <AppAside :categories="categories" :open="isAsideOpen" @close="isAsideOpen = false"></AppAside>
        <div class="main-content">
            <slot></slot>
        </div>
    </main>
    <AppFooter />
</template>

<style lang="scss" scoped>
.main-content {
    min-height: 100%;
}

main {
    position: relative;
}

@media (min-width: 60rem) {
    main {
        display: grid;
        grid-template-columns: 15rem 1fr;
        gap: 0;
    }

    .main-content {
        min-width: 100%;
        padding: 0 1rem;
    }
}
</style>
