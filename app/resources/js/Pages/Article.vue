<script setup>
import NewsItem from '../components/molecules/NewsItem.vue';
import AppArticle from '../components/organisms/AppArticle.vue';
import NewsList from '../components/organisms/NewsList.vue';

defineProps({
    newsitem: Object,
    other_newsitems: Array
})

</script>

<template>

    <Head :title="newsitem.title" />
    <AppArticle :newsitem="newsitem" />
    <NewsList class="article-bottom" :title="'Lees ook'" :newsitems="other_newsitems"></NewsList>
</template>

<style lang="scss" scoped></style>
