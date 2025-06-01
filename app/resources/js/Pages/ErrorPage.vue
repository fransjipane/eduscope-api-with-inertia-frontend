<script setup>
import { Head } from '@inertiajs/vue3'
import { computed, onMounted } from 'vue'

const props = defineProps({ status: Number })

const title = computed(() => {
    return {
        503: '503: Service Niet Beschikbaar',
        500: '500: Serverfout',
        404: '404: Pagina Niet Gevonden',
        403: '403: Toegang Geweigerd',
    }[props.status]
})

const description = computed(() => {
    return {
        503: 'Sorry, we voeren momenteel onderhoud uit. Probeer het later opnieuw.',
        500: 'Oeps, er is iets misgegaan op onze servers.',
        404: 'Sorry, de pagina die je zoekt kon niet worden gevonden.',
        403: 'Sorry, je hebt geen toegang tot deze pagina.',
    }[props.status]
})

</script>


<template>

    <Head :title="title" />
    <div>
        <h1>{{ title }}</h1>
        <div>{{ description }}</div>
    </div>
</template>

<style lang="scss" scoped>
h1 {
    font-weight: 700;
    color: var(--color-accent);
}
</style>
