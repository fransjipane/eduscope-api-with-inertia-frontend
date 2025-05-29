<script setup>
import { computed } from 'vue';
import {useTimeAgo} from '../../composables/timeAgo'

const props = defineProps({
    newsitem: Object
})

/* const vEllipsis = {
  mounted(el, binding) {
      el.innerText = el.innerText.substring(0, binding.value.length) + binding.value.symbol
  }
} */

const publishedAgo = computed(() => useTimeAgo(props.newsitem.created_at));


</script>

<template>
    <li>
        <div class="content">
            <h3>{{newsitem.title}}</h3>
            <time :datetime="newsitem.updated_at">{{publishedAgo}}</time>
            <p v-ellipsis="{ length: 200, symbol: '...' }">{{newsitem.sections[0].text + " " + newsitem.sections[1].text}}</p>
            <Link :href="'/' + newsitem.id">
            Lees meer
            </Link>
        </div>
        <figure>
        <img src="https://jecrcuniversity.edu.in/wp-content/uploads/2023/02/7-THINGS-TO-MAKE-STUDENTS-LIFE-EASIER-1536x864.jpg.webp" :alt="newsitem.img_alt">
        </figure>
    </li>
</template>

<style lang="scss" scoped>
      li {
        display: flex;
        flex-direction: column;
        border-radius: var(--border-radius-card);
        box-shadow: 0 0 10px 0 rgba($color: #000000, $alpha: .3);

        .content {
          order: 2;
          padding: 2rem;

          h3 {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--color-primary);
          }

          p {
            margin: 1.2rem 0;
          }

          a:hover {
            text-decoration: underline;
          }

          time {
            font-size: .9rem;
            font-weight: 300;
          }
        }
      }

  figure, img {
    order: 1;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    border-top-left-radius: var(--border-radius-card);
    border-top-right-radius: var(--border-radius-card);

    img {
      height: 100%;
    }
  }
</style>
