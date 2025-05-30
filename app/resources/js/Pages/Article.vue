<script setup>
import AppArticle from '../components/organisms/AppArticle.vue';

defineProps({
    newsitem: Object
})

</script>

<template>

    <Head :title="newsitem.title" />
    <AppArticle :newsitem="newsitem" />
</template>

<style lang="scss" scoped></style>
