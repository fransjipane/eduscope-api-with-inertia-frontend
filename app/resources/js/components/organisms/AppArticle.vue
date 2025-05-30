<script setup>
import IconClock from '@/components/icons/IconClock.vue';
import { computed, defineProps } from 'vue';
import { useTimeAgo } from '../../composables/timeAgo';


const props = defineProps({
    newsitem: Object
})

const publishedAgo = computed(() => useTimeAgo(props.newsitem.created_at));


</script>

<template>
    <article>
        <h1>{{ newsitem.title }}</h1>
        <div class="info">
            <div class="author"><span class="author-label">{{ newsitem.writer.first_name + " " +
                newsitem.writer.last_name }}</span></div>
            <div class="posted">
                <IconClock class="clock-icon" /><time ::datetime="newsitem.updated_at">{{ publishedAgo
                }}</time>
            </div>
        </div>
        <!-- Maybe opening image -->
        <figure>
            <img src="https://images.pexels.com/photos/1106468/pexels-photo-1106468.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1"
                :alt="newsitem.img_alt">
        </figure>
        <p v-for="section in newsitem.sections" :key="section.order">
            {{ section.text }}
        </p>
    </article>
</template>

<style lang="scss" scoped>
h1,
h3 {
    order: 1;
}

figure {
    order: 2;
}

h1 {
    color: var(--color-accent);
    font-weight: 600;
    font-size: 1.7rem;
    line-height: 2.1rem;
    word-break: break-word;
}

figure,
img {
    aspect-ratio: 16 / 9;
    width: 100vw;
    margin-left: -1.25rem;
}

img {
    object-fit: cover;
}

figure {
    margin: 1rem 0 .5rem 0;
}

p {
    margin: .5rem 0;
    line-height: 1.5rem;
    order: 4;
}

article {
    width: 100%;
    padding: 1rem 0;
    margin-bottom: 1rem;
    border-bottom: var(--border-grey-thin);
    display: flex;
    flex-direction: column;


    .info {
        margin: .5rem 0;
        order: 3;

        .author-label {
            font-weight: 500;
            color: var(--color-primary);
        }
    }
}

/* section {
    display: flex;
    flex-direction: column;

    h2 {
        font-size: 1.2rem;
        margin-bottom: 1rem;
    }

    ul {
        display: flex;
        flex-direction: column;
        gap: 2rem;

        li {
            display: flex;
            flex-direction: column;
            position: relative;
            padding: 1rem;
            box-shadow: 0px 5px 10px 0px rgba($color: #000000, $alpha: .2);

            h3 {
                order: 3;
                color: var(--color-accent);
                font-weight: 600;
                margin: .5rem 0;
            }

            figure,
            img {
                order: 1;
                width: 100%;
                margin: unset;
            }

            .posted {
                order: 2;
            }
        }
    }
} */
</style>
