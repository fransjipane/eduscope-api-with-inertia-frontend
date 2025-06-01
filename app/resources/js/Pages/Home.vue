<script setup>
import { Link } from '@inertiajs/vue3';
import NewsItem from '../components/molecules/NewsItem.vue';
import { computed } from 'vue';
import { useTimeAgo } from '../composables/timeAgo';
import IconClock from '../components/icons/IconClock.vue'

const props = defineProps({
    newsitems: Array,
    featured_newsitem: Object,
    category: Object,
})

const pulishedAgo = computed(() => useTimeAgo(props.featured_newsitem.updated_at))

</script>

<template>

    <Head title="Nieuws" />
    <section class="heading">
        <h1>Welkom op <span class="visually-hidden">Eduscope!</span></h1>
        <img src="../../img/eduscope.png" alt="Eduscope logo">
        <p>Hier lees je waar we mee bezig zijn: actuele ontwikkelingen, inspirerende projecten, scherpe opinies en
            verhalen
            die er toe doen. Een plek voor wie wil weten, denken, delen. </p>
    </section>
    <section class="featured">
        <h2>In de kijker</h2>
        <article class="featured-item">
            <figure><img
                    src="https://jecrcuniversity.edu.in/wp-content/uploads/2023/02/7-THINGS-TO-MAKE-STUDENTS-LIFE-EASIER-1536x864.jpg.webp"
                    :alt="featured_newsitem.img_alt"></figure>
            <div class="featured-content">
                <div class="posted">
                    <IconClock class="clock-icon" />
                    <time :datetime="featured_newsitem.updated_at">
                        {{ pulishedAgo }}
                    </time>
                </div>
                <h3>{{ featured_newsitem.title }}</h3>
            </div>
            <Link class="overlay-link" :href="`/${featured_newsitem.id}`">
            Lees meer
            </Link>
        </article>
    </section>
    <section class="recent">
        <h2 v-if="category">{{ category.title }}</h2>
        <h2 v-else>Zojuist binnen</h2>
        <ul v-if="newsitems.length >= 1">
            <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
            </NewsItem>
            <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
            </NewsItem>
            <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
            </NewsItem>
            <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
            </NewsItem>
            <NewsItem v-for="newsitem in newsitems" :key="newsitem.id" :newsitem="newsitem">
            </NewsItem>
        </ul>
        <span v-else>Er is nog niets gepubliceerd, kom later nog eens terug</span>
    </section>
</template>

<style lang="scss" scoped>
img {
    width: 100%;
}

span {
    color: var(--color-text-grey);
    font-weight: 300;
}

.heading {
    padding: 2.5rem 0;
    text-align: center;
    margin: 0 auto;
    max-width: 35rem;

    h1 {
        display: flex;
        flex-direction: column;
        font-size: clamp(1.7rem, 5vw, 2.3rem);
    }

    img {
        max-width: 20rem;
        height: auto;
    }
}

h2,
h1 {
    font-size: clamp(1.5rem, 6vw, 1.7rem);
    font-weight: 600;
    margin-bottom: 1.5rem;
    text-transform: uppercase;
}

section.featured {
    margin: 1rem auto;
    padding: 2rem;
    background: linear-gradient(327deg, rgb(177, 119, 119) 0%, #870303 100%);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.55);

    h2 {
        width: 100%;
        text-align: center;
        color: var(--color-text-white);
    }

    .featured-item {
        display: flex;
        flex-direction: column;
        position: relative;

        img {
            border-radius: 16px;
        }

        .featured-content {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-top: 1.5rem;

            .posted {
                order: 1;


                time,
                .clock-icon {
                    color: var(--color-text-white);
                }
            }

            h3 {
                line-height: 130%;
                font-weight: 600;
                font-size: clamp(1.2rem, 2vw, 2.3rem);
                color: var(--color-text-white);
                order: 2;
            }
        }
    }
}

section:not(.heading, .featured) {
    margin: 2rem 0;
    padding: 1rem 0;
}

ul {
    display: flex;
    flex-direction: column;
    flex-wrap: wrap;
    gap: 2rem;
}

@media (min-width: 40rem) {
    section.featured {
        max-width: 100%;
        width: 100%;
        margin: 3rem 0;

        .featured-item {
            flex-direction: row;
            gap: 1rem;
        }
    }

    ul {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
}

@media (min-width: 120rem) {
    ul {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
    }
}
</style>
